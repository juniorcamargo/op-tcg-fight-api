# Arquitetura do Projeto — One Piece TCG

Este documento descreve as decisões de design e padrões arquiteturais do simulador. O objetivo é aprendizado — cada seção responde **o quê fizemos**, **por quê fizemos** e **qual a vantagem**.

---

## Índice

1. [Domain-Driven Design (DDD)](#1-domain-driven-design-ddd)
2. [Os 3 Bounded Contexts](#2-os-3-bounded-contexts)
3. [Clean Architecture e Camadas](#3-clean-architecture-e-camadas)
4. [Ports & Adapters (Inversão de Dependência)](#4-ports--adapters-inversão-de-dependência)
5. [Agregados (Aggregates)](#5-agregados-aggregates)
6. [Use Cases (Camada de Application)](#6-use-cases-camada-de-application)
7. [Anti-Corruption Layer](#7-anti-corruption-layer)
8. [Entidades e Tokens](#8-entidades-e-tokens)
9. [Value Objects](#9-value-objects)
10. [Rich Domain Model](#10-rich-domain-model)
11. [Domain Collections](#11-domain-collections)
12. [Domain Exceptions](#12-domain-exceptions)
13. [Testes de Comportamento com Pest](#13-testes-de-comportamento-com-pest)

---

## 1. Domain-Driven Design (DDD)

### O que é

DDD é uma abordagem onde o **modelo de negócio** (o domínio) é o centro da arquitetura. Em vez de começar pelo banco de dados, pela API ou pelo framework, começamos pelo problema real: as regras do jogo.

### Por que usamos

O One Piece TCG tem regras complexas e específicas: cartas com status Active/Rested, restrições de cores no deck, limite de personagens em campo, bônus de poder dos Dons, fases de turno, combate. Sem DDD, essas regras estariam espalhadas em controllers e services, tornando o código difícil de entender e de manter.

Com DDD, **cada regra de negócio vive no lugar que faz sentido semanticamente**:

- "Personagem só pode atacar se Active" → dentro do `CharacterToken`
- "Área suporta no máximo 5 personagens" → dentro do `CharacterArea`
- "Player coordena transições entre zonas" → dentro do agregado `Player`

### Ubiquitous Language

Um dos pilares do DDD é usar **a mesma linguagem do domínio no código**. Quando o game designer fala "a carta está Rested", o código tem `CardStatus::RESTED`. Quando ele fala "o Don está attached", o código tem `DonToken->attachTo()`.

---

## 2. Os 3 Bounded Contexts

O projeto é dividido em **3 Bounded Contexts** — áreas com linguagem e responsabilidades bem definidas e separadas. A divisão foi motivada pelo fato de que a palavra "carta" significa coisas diferentes dependendo do contexto:

| Situação | O que "carta" significa |
|---|---|
| Construindo um deck | Definição impressa: código, custo, poder, cores — **imutável** |
| No meio de uma partida | Token com estado: Active/Rested, efeitos temporários — **mutável** |
| Registrando histórico | Entrada em um log de sessão — **persistida** |

Quando o mesmo conceito tem semânticas diferentes em áreas distintas, é sinal de que há contextos diferentes.

### `Catalog` — Definição das Cartas

**Linguagem:** card code, edição, raridade, poder impresso, custo impresso, atributo, tipo.

**Responsabilidade:** O que as cartas *são*, com seus atributos impressos. Imutável. Fonte da verdade sobre cada carta que existe no jogo.

### `GameEngine` — Motor do Jogo

**Linguagem:** token, zona, fase, status (Active/Rested), atacar, descansar, ativar, anexar, dano, vida.

**Responsabilidade:** Simulação pura em memória das regras do jogo. Tokens com estado mutável, zonas do tabuleiro, regras de turno e combate.

### `MatchManagement` — Sessão de Partida

**Linguagem:** sessão, log de eventos, resultado, replay.

**Responsabilidade:** Persistência e histórico de partidas. Integra o motor de jogo com o mundo externo (banco de dados, API).

### Estrutura de Pastas

```
src/
├── Catalog/
│   ├── Domain/
│   │   ├── Entities/       # CardDefinition e subclasses
│   │   ├── ValueObjects/   # CardCode, CardColor, CardColors, CardAttribute, EventPhase, CardRarity
│   │   ├── Repositories/   # CardDefinitionRepository (interface — Port)
│   │   └── Exceptions/
│   └── Application/
│       ├── UseCases/       # FindCardByCode, SearchCards
│       └── DTOs/
│
├── GameEngine/
│   ├── Domain/
│   │   ├── Aggregates/     # Player, Match
│   │   ├── Entities/
│   │   │   └── Tokens/     # GameToken, LeaderToken, CharacterToken, EventToken, StageToken, DonToken
│   │   ├── Collections/    # Hand, MainDeck, DonDeck, CharacterArea, DonArea, StageArea, LifeArea, Trash
│   │   ├── ValueObjects/   # CardStatus, TurnPhase, WinReason, CardSnapshot, DonCost, PowerValue
│   │   ├── Services/       # CombatResolver, RefreshPhaseService, DonPhaseService, WinConditionChecker
│   │   ├── Events/         # MatchStarted, CardPlayed, AttackDeclared, LifeDamageTaken, MatchEnded
│   │   ├── Ports/          # CardDefinitionProvider (ACL para o Catalog)
│   │   └── Exceptions/
│   └── Application/
│       ├── UseCases/       # StartMatch, PlayCharacter, AttachDon, DeclareAttack, AdvancePhase
│       ├── DTOs/           # Inputs e Outputs de cada Use Case
│       └── Ports/          # MatchRepository (para persistência futura)
│
├── MatchManagement/
│   ├── Domain/
│   │   ├── Entities/       # MatchSession
│   │   ├── ValueObjects/   # MatchResult
│   │   └── Repositories/   # MatchSessionRepository (interface — Port)
│   └── Application/
│       ├── UseCases/       # GetMatchState, ListMatches
│       └── DTOs/
│
└── Shared/
    └── Domain/
        ├── ValueObjects/   # Uuid (base abstrata)
        └── Events/         # DomainEvent (abstract)
```

---

## 3. Clean Architecture e Camadas

### A Regra de Dependência

A Clean Architecture impõe uma regra simples: **dependências sempre apontam para dentro**. O círculo mais interno (Domínio) não conhece nada dos círculos externos.

```
┌────────────────────────────────────────┐
│  app/ (Presentation + Infrastructure)  │  ← conhece tudo
├────────────────────────────────────────┤
│  Application (Use Cases, Ports)        │  ← conhece o Domínio, não conhece app/
├────────────────────────────────────────┤
│  Domain (Entities, Aggregates,         │  ← não conhece nada externo
│          Services, Ports interfaces)   │
└────────────────────────────────────────┘
```

Na prática:

- `Domain` não tem `use Illuminate\...` (exceto utilitários como `Str::uuid()`)
- `Application/UseCases` não têm `use App\...` — só importam de `Domain`
- Controllers em `app/` invocam Use Cases, mas Use Cases não conhecem `Request` nem `Response`

### Por que isso importa

1. **Testabilidade**: Domain e Application são testáveis sem subir o Laravel, sem banco de dados. Os testes rodam em milissegundos.
2. **Portabilidade**: Se o framework mudar, o domínio e os use cases não mudam.
3. **Clareza**: As regras de negócio estão separadas dos detalhes de infraestrutura.

---

## 4. Ports & Adapters (Inversão de Dependência)

### O problema

O `GameEngine` precisa dos atributos de uma carta para criar um token. Esses atributos vêm do `Catalog`. Se `GameEngine` importar diretamente uma classe do `Catalog`, os dois contextos ficam acoplados — uma mudança no `Catalog` afeta o `GameEngine`.

### A solução: Port no Domínio, Adapter na Infraestrutura

O **Domain define o contrato** (Port) de que precisa. A **infraestrutura implementa** (Adapter) esse contrato. O domínio nunca sabe qual implementação está sendo usada.

```php
// Port — definido pelo GameEngine em seu próprio domínio
// src/GameEngine/Domain/Ports/CardDefinitionProvider.php
interface CardDefinitionProvider
{
    public function resolveCard(CardCode $cardCode): CardSnapshot;
}
```

```php
// Adapter — implementação InMemory para desenvolvimento sem banco
// app/Adapters/InMemoryCardDefinitionProvider.php
class InMemoryCardDefinitionProvider implements CardDefinitionProvider
{
    public function resolveCard(CardCode $cardCode): CardSnapshot
    {
        // retorna CardSnapshot com dados hardcoded para testes e desenvolvimento
    }
}
```

```php
// Binding no Service Container
// app/Providers/AppServiceProvider.php
$this->app->bind(CardDefinitionProvider::class, InMemoryCardDefinitionProvider::class);
```

Quando o banco de dados for adicionado, **apenas o binding muda** — o `GameEngine` não toca.

### Ports definidos no projeto

| Port (interface) | Definido em | Implementado em |
|---|---|---|
| `CardDefinitionProvider` | `GameEngine/Domain/Ports/` | `app/Adapters/InMemoryCardDefinitionProvider` |
| `MatchRepository` | `GameEngine/Application/Ports/` | `app/Adapters/InMemoryMatchRepository` |
| `CardDefinitionRepository` | `Catalog/Domain/Repositories/` | `app/Repositories/` (futuro) |
| `MatchSessionRepository` | `MatchManagement/Domain/Repositories/` | `app/Repositories/` (futuro) |

---

## 5. Agregados (Aggregates)

### O que é um Aggregate

Um **Aggregate** é um cluster de entidades e value objects tratado como uma unidade. Ele tem um **Aggregate Root** — a única porta de entrada para modificar qualquer coisa dentro do cluster.

### Por que precisamos de `Player` e `Match`

Antes, as Collections (`CharacterArea`, `Hand`, `DonArea`, etc.) existiam isoladas. Nada impedia que código externo manipulasse `CharacterArea` diretamente sem verificar o custo em Don, ou que removesse uma carta da `Hand` sem colocá-la em nenhum lugar.

O Aggregate Root `Player` é o **guardião das invariantes entre zonas**:

```php
// Sem agregado — qualquer código pode fazer isso (incorreto):
$characterArea->add($token);  // pagou o custo em Don? removeu da Hand? não sabemos.

// Com agregado Player — a invariante é garantida:
$player->playCharacter($tokenId, new DonCost(3));
// Player internamente: verifica Hand, verifica DonArea, paga custo, move para CharacterArea
```

### `Player` — Aggregate Root do jogador

Agrupa todas as zonas e garante que transições entre elas sejam válidas:

- `drawCard()` — remove do `MainDeck`, adiciona à `Hand`. Sinaliza derrota se deck vazio.
- `playCharacter(tokenId, DonCost)` — remove da `Hand`, repousa Dons para pagar custo, adiciona ao `CharacterArea`.
- `attachDon(donId, targetId)` — move Don do `DonArea` para o Token alvo.
- `receiveLifeDamage()` — remove topo da `LifeArea`, adiciona à `Hand`. Sinaliza derrota se vida vazia.

As Collections (`CharacterArea`, `Hand`, etc.) são **privadas ao `Player`** — código externo não as manipula diretamente.

### `Match` — Aggregate Root da partida

Orquestra dois `Player`, o turno atual e as fases:

- Valida que ações só ocorrem na fase correta (`IllegalPhaseActionException` se violado)
- Valida de quem é o turno (`NotYourTurnException` se violado)
- Delega às fases seus Domain Services correspondentes
- Verifica condições de vitória após cada ação relevante

---

## 6. Use Cases (Camada de Application)

### O que é um Use Case

Um Use Case orquestra o domínio para realizar uma operação de negócio. Ele recebe um **DTO de entrada**, coordena entidades e domain services, e retorna um **DTO de saída**. Não conhece HTTP, banco de dados ou qualquer infraestrutura.

```
Controller → (DTO Input) → UseCase → Domain → (DTO Output) → Controller → Response HTTP
```

### Diferença entre Use Case e Domain Service

| | Use Case | Domain Service |
|---|---|---|
| **Camada** | Application | Domain |
| **Conhece** | Domínio + Ports | Apenas entidades do domínio |
| **Coordena** | Múltiplos agregados | Lógica que não pertence a uma entidade |
| **Exemplo** | `StartMatchUseCase` | `CombatResolver` |

### Exemplo: `StartMatchUseCase`

```php
// src/GameEngine/Application/UseCases/StartMatchUseCase.php
final class StartMatchUseCase
{
    public function __construct(
        private CardDefinitionProvider $cardProvider,
        private MatchRepository $matchRepository,
    ) {}

    public function execute(StartMatchInput $input): MatchStateOutput
    {
        $playerOne = Player::create(
            PlayerId::fromString($input->playerOneId),
            $this->buildLeaderToken($input->playerOneDeck->leaderCode),
            $this->buildDeck($input->playerOneDeck->cardCodes),
        );

        $playerTwo = Player::create(
            PlayerId::fromString($input->playerTwoId),
            $this->buildLeaderToken($input->playerTwoDeck->leaderCode),
            $this->buildDeck($input->playerTwoDeck->cardCodes),
        );

        $match = Match::start(MatchId::generate(), $playerOne, $playerTwo);

        $this->matchRepository->save($match);

        return MatchStateOutput::fromMatch($match);
    }
}
```

### Use Cases do `GameEngine`

| Use Case | O que faz |
|---|---|
| `StartMatchUseCase` | Cria `Match` com dois `Player`, define turno inicial |
| `AdvancePhaseUseCase` | Move para a próxima `TurnPhase`, delega ao Domain Service da fase |
| `PlayCharacterUseCase` | Chama `$player->playCharacter()`, valida fase e turno via `Match` |
| `PlayEventUseCase` | Chama `$player->playEvent()` |
| `AttachDonUseCase` | Chama `$player->attachDon()` |
| `DeclareAttackUseCase` | Chama `CombatResolver`, aplica resultado ao `Player` defensor |

---

## 7. Anti-Corruption Layer

### O problema

`GameEngine` e `Catalog` usam o conceito de "carta", mas com semânticas diferentes:

- `Catalog`: carta é uma **definição estática** com `cardCode`, `name`, `rarity`, `CardSet`
- `GameEngine`: carta é um **token dinâmico** com `status`, `temporaryEffects`

Se o `GameEngine` importar `CardDefinition` do `Catalog`, fica acoplado ao modelo do `Catalog`. Uma mudança na estrutura de `CardDefinition` quebraria o `GameEngine`.

### A solução: `CardSnapshot`

O `GameEngine` define seu próprio value object `CardSnapshot` — uma **tradução** dos atributos de catálogo para o que o motor de jogo precisa:

```php
// src/GameEngine/Domain/ValueObjects/CardSnapshot.php
final readonly class CardSnapshot
{
    public function __construct(
        public CardCode $cardCode,
        public int $power,
        public int $cost,
        public CardColors $colors,
        public CardAttribute $attribute,
    ) {}
}
```

O Adapter (`CatalogCardDefinitionProvider`) faz a tradução de `CardDefinition` (Catalog) para `CardSnapshot` (GameEngine). Essa é a **Anti-Corruption Layer** — o ponto onde os vocabulários se traduzem sem contaminar o domínio.

---

## 8. Entidades e Tokens

### Por que renomeamos `GameCard` para `*Token`

A nomenclatura `GameCard` sugeria que a entidade *é* uma carta. Mas em jogo, a entidade é um **token** — uma instância de jogo que *representa* uma carta. Dois tokens podem representar a mesma carta (mesmo `cardCode`) mas são entidades distintas com UUIDs diferentes.

O nome `*Token` (ex: `CharacterToken`, `LeaderToken`) deixa clara essa distinção.

### A Hierarquia

```
GameToken                       ← identidade (UUID), status (Active/Rested), temporaryEffects
    │
    ├── LeaderToken             ← snapshot do Catalog (power, life), canBeTargeted() = sempre true
    ├── CharacterToken          ← snapshot (power, cost, counter), canBeTargeted() = só quando Rested
    ├── EventToken              ← snapshot (cost, allowedPhases), isPlayableIn(EventPhase)
    └── StageToken              ← snapshot (cost)

DonToken (extends GameToken)    ← attachedTo: LeaderToken|CharacterToken|null, powerBonus()
```

### Estado Mutável vs Dados de Catálogo

Cada token carrega um `CardSnapshot` (imutável — dados de catálogo) e estado mutável próprio:

```php
abstract class GameToken
{
    private string $id;          // UUID — imutável
    private CardStatus $status;  // mutável: Active ↔ Rested
    private array $temporaryEffects; // mutável: efeitos de turno
    private CardSnapshot $snapshot;  // imutável: dados do Catalog
}
```

---

## 9. Value Objects

### O que são

Value Objects representam conceitos do domínio **definidos pelos seus valores, não por identidade**. São imutáveis: uma vez criados, não mudam.

### Enums como Value Objects

```php
enum CardStatus: string
{
    case ACTIVE  = 'Active';
    case RESTED  = 'Rested';

    public function isActive(): bool { return $this === self::ACTIVE; }
    public function isRested(): bool  { return $this === self::RESTED; }
}
```

**Por que enum em vez de string?** O PHP garante que só valores válidos existem. `CardStatus::RESTED` é impossível de errar com typo. A string `'rested'` não é.

### `CardColors` — Final Class Imutável

```php
final class CardColors
{
    public function __construct(array $colors)
    {
        // valida: 1-2 cores, sem duplicatas — falha na construção se inválido
    }
}
```

**`final`** impede herança que poderia introduzir mutabilidade. **Validar no construtor** garante que um `CardColors` inválido nunca existe.

### `CardSnapshot` — Valor imutável de tradução

Carrega dados do catálogo dentro do `GameEngine` sem importar `CardDefinition`. É `readonly` — nenhum campo pode ser alterado após a criação.

### `TurnPhase` — Estado de turno

```php
enum TurnPhase
{
    case REFRESH;
    case DRAW;
    case DON;
    case MAIN;
    case END;

    public function next(): self { /* retorna a próxima fase em sequência */ }
}
```

---

## 10. Rich Domain Model

### Anemic vs Rich

O modelo anêmico coloca regras em services externos — a entidade é só um saco de dados:

```php
// ANÊMICO — evite
class CharacterToken { public string $status; }
class CombatService  { public function canAttack($c): bool { return $c->status === 'Active'; } }
```

O modelo rico coloca o comportamento dentro da entidade:

```php
// RICO — o que fazemos
class GameToken {
    public function canAttack(): bool  { return $this->status->isActive(); }
    public function rest(): void       { $this->status = CardStatus::RESTED; }
    public function activate(): void   { $this->status = CardStatus::ACTIVE; }
}

class CharacterToken extends GameToken {
    public function canBeTargeted(): bool { return $this->status->isRested(); }
}

class LeaderToken extends GameToken {
    public function canBeTargeted(): bool { return true; } // sempre alvo
}
```

**Vantagens:** a regra e os dados estão no mesmo lugar. Polimorfismo elimina `if ($token instanceof LeaderToken)` espalhado pelo código.

---

## 11. Domain Collections

### O problema com arrays simples

Arrays não conhecem regras de negócio. Qualquer chamador pode inserir quantos elementos quiser. As Domain Collections encapsulam as **invariantes de cada zona**:

```php
class CharacterArea
{
    public function add(CharacterToken $character): void
    {
        if ($this->isFull()) {
            throw new CharacterAreaFullException();
        }
        $this->characters[] = $character;
    }
}
```

É impossível ter mais de 5 personagens no `CharacterArea` — a invariante é garantida por design.

### Collections como internas ao `Player`

As Collections não são acessadas diretamente de fora do agregado `Player`. O único ponto de entrada é o `Player`. Isso garante que nenhuma transição de zona ocorra sem passar pela validação do agregado.

---

## 12. Domain Exceptions

Exceções tipadas expressam o vocabulário do negócio:

```php
throw new CharacterAreaFullException();      // regra de zona
throw new IllegalPhaseActionException();     // regra de fase de turno
throw new NotYourTurnException();            // regra de ordem de jogo
throw new InvalidAttackTargetException();    // regra de combate
```

Permitem captura seletiva no controller e documentam o que pode dar errado no domínio.

---

## 13. Testes de Comportamento com Pest

### Filosofia: testar comportamento, não estrutura

```php
// FRÁGIL — testa estrutura interna
expect($character->status)->toBe('Active');

// ROBUSTO — testa a regra de negócio
test('character can attack when Active', function () {
    expect(makeCharacterToken()->canAttack())->toBeTrue();
});
```

### Os nomes dos testes são as regras do jogo

```
✓ character token can attack when Active
✓ character token cannot attack when Rested
✓ only Player can move card between zones
✓ Match rejects action when it is not player's turn
✓ CombatResolver deals damage when attacker power exceeds defender power
```

### Testes de Use Cases sem infraestrutura

Use Cases são testados com adapters InMemory — sem HTTP, sem banco:

```php
test('StartMatchUseCase creates match with two players', function () {
    $useCase = new StartMatchUseCase(
        new InMemoryCardDefinitionProvider(),
        new InMemoryMatchRepository(),
    );

    $output = $useCase->execute(StartMatchInput::fake());

    expect($output->status)->toBe(MatchStatus::IN_PROGRESS);
    expect($output->currentPhase)->toBe(TurnPhase::REFRESH);
});
```

### Factory Functions e Datasets

```php
// Factory function: intenção clara, sem ruído de construção
function makeCharacterToken(int $power = 3000): CharacterToken { ... }

// Dataset: um teste cobre todos os casos sem duplicação
test('all turn phases have a defined next phase', function (TurnPhase $phase) {
    expect($phase->next())->toBeInstanceOf(TurnPhase::class);
})->with(TurnPhase::cases());
```

---

## Resumo das Técnicas

| Técnica | Onde Usamos | Principal Vantagem |
|---|---|---|
| DDD | Toda a camada | Código fala a linguagem do negócio |
| 3 Bounded Contexts | `Catalog`, `GameEngine`, `MatchManagement` | Separação por semântica de domínio |
| Clean Architecture | `Domain` ← `Application` ← `app/` | Dependências sempre apontam para dentro |
| Ports & Adapters | `CardDefinitionProvider`, `MatchRepository` | Infraestrutura substituível sem tocar no domínio |
| Aggregates | `Player`, `Match` | Invariantes entre zonas garantidas por design |
| Use Cases | `GameEngine/Application/UseCases/` | Orquestração de domínio isolada de HTTP |
| Anti-Corruption Layer | `CardSnapshot` + `CardDefinitionProvider` | Contextos independentes sem acoplamento |
| Tokens | `CharacterToken`, `LeaderToken`, etc. | Instância de jogo separada da definição de catálogo |
| Value Objects imutáveis | `CardColors`, `CardSnapshot`, `TurnPhase` | Estado consistente garantido |
| Rich Domain Model | `canAttack()`, `canBeTargeted()`, etc. | Regras coesas com seus dados |
| Domain Collections | `CharacterArea`, `MainDeck`, etc. | Invariantes de zona garantidas por design |
| Domain Exceptions | `CharacterAreaFullException`, etc. | Vocabulário de negócio nos erros |
| Teste de comportamento | Todos os testes | Robusto a refatoração interna |
| InMemory Adapters | Testes de Use Cases | Testes rápidos sem banco de dados |
