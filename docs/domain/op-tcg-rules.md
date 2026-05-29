# 🏴‍☠️ One Piece TCG: Especificação de Domínio e Regras

Este documento serve como a especificação de design de domínio para o simulador do **One Piece TCG**. Ele descreve os componentes do jogo, suas relações e as regras de estado que governarão o motor da aplicação.

---

## 1. As Entidades do Jogo (Visão Geral)

O One Piece TCG é jogado entre dois jogadores, onde o objetivo principal é reduzir a Vida do Líder oponente a zero ou esgotar as cartas do Deck dele. O jogo é composto pelas seguintes entidades físicas:

### 🃏 O ecossistema de Cartas (Main Deck)
* **Líder (Leader):** A carta central do seu deck. Ela dita sua quantidade de vida inicial, suas cores permitidas na construção do deck e possui o poder base que o oponente deve superar para te dar dano. Nunca sai do campo.
* **Personagem (Character):** Os combatentes que você invoca pagando um custo de Don!!. Eles atacam, defendem e possuem habilidades ativas ou passivas.
* **Evento (Event):** Cartas de feitiço/ações instantâneas. São jogadas da mão, executam um efeito e vão direto para a Trash (Descarte). Podem ser usadas no seu turno (Main) ou no turno do oponente para defesa (Counter).
* **Palco (Stage):** Cartas de terreno. Você pode ter apenas uma ativa em campo por vez. Elas fornecem efeitos passivos ou ativáveis constantes para o seu tabuleiro.

### 🪙 O ecossistema de Recursos (Don!! Deck)
* **Don!!:** O recurso/moeda do jogo. Fica em um deck separado de exatamente 10 cartas. Eles entram em jogo na **Don!! Area** a cada turno e têm dupla função: ser virados para pagar o custo de cartas ou ser anexados (*attached*) aos seus Personagens/Líder para aumentar o Poder de ataque ou ativar efeitos específicos.

---

## 2. Árvore de Entidades e Relacionamentos

Para a modelagem do código, utilizaremos uma estrutura de herança e composição. Todas as entidades físicas na mesa herdam propriedades de estado comuns de `GameEntity`, mas se dividem em cartas de jogo (`GameCard`) e cartas de recurso (`DonCard`).

```text
GameEntity
│   ├── Atributos:
│   │   ├── id: UUID
│   │   ├── status: Active | Rested
│   │   └── temporaryEffects: List
│
├── GameCard (Herda de GameEntity)
│   ├── Atributos:
│   │   ├── cardCode: String (ex: OP01-01)
│   │   ├── name: String
│   │   ├── colors: List
│   │   └── types: List
│   │
│   └── Subclasses:
│       ├── Leader (Líder)
│       ├── Character (Personagem)
│       ├── Event (Evento)
│       └── Stage (Palco)
│
└── DonCard (Herda de GameEntity)
    └── Atributos:
        └── attachedTo: Character | Leader
```

### Detalhes das Subclasses (Atributos Específicos)

* **Leader:** `power: Int`, `life: Int`, `attribute: Attribute`
* **Character:** `cost: Int`, `power: Int`, `counter: Int?`, `attribute: Attribute`
* **Event:** `cost: Int`, `allowedPhases: List<EventPhase>` (Main, Counter)
* **Stage:** `cost: Int`

---

## 3. Estados e Regras de Transição

Para o simulador funcionar sem bugs, o motor de regras precisa validar estritamente as transições de estado das entidades:

### 🪙 Regras Avançadas do Don!!
1.  **Geração:** No início do turno (Refresh Phase), 2 Dons!! são movidos do `Don!! Deck` para a `Don!! Area` em modo `Active` (exceto no primeiro turno do primeiro jogador, que ganha apenas 1). O limite máximo na Don Area é 10.
2.  **Gasto (Resting):** Para jogar uma carta de custo X, X Dons!! na `Don!! Area` devem mudar de `Active` para `Rested`.
3.  **Anexação (Attaching):** Um Don!! pode ser anexado a um Personagem ou Líder a partir da `Don!! Area`.
    * **Preservação de Status:** Se um Don!! `Active` for anexado, ele permanece `Active`. Se um Don!! `Rested` for anexado, ele **permanece Rested**.
    * **Imunidade a Efeitos:** Dons!! anexados a um Personagem ou Líder **não podem sofrer efeitos de Rest** por habilidades de cartas do oponente.
    * **Modificador de Atributo:** Enquanto `DonCard.attachedTo != null`, o alvo ganha $+1000$ de `power` temporário exclusivamente durante o turno do seu dono (Your Turn). Esse bônus não se aplica quando o oponente está atacando no turno dele.
4.  **Desanexação:** No final do turno (End Phase), todos os Dons anexados voltam automaticamente para a `Don!! Area` genérica do jogador, limpando a propriedade `attachedTo`. Todos os Dons do jogador (anexados ou não) tornam-se `Active` apenas na Refresh Phase do seu próprio próximo turno.

### ⚔️ Regras de Combate e Fadiga (Active vs Rested)
* Apenas entidades em modo `Active` podem declarar ataque.
* Ao declarar ataque, o status da entidade muda imediatamente para `Rested`.
* Apenas Personagens em modo `Rested` podem ser alvos de ataques do oponente (Líderes podem ser atacados independente do seu status atual de Active ou Rested).

---

## 🗺️ 4. As Zonas de Jogo (Gerenciamento de Estado do Player)

Cada instância de `Player` na `Match` controlará as seguintes coleções de entidades:

| Zona de Jogo | Tipo de Dado | Visibilidade | Regra de Negócio Inicial |
| :--- | :--- | :--- | :--- |
| **MainDeck** | `Stack<GameCard>` | Privada (Oculta) | Deve conter exatamente 50 cartas no início. |
| **DonDeck** | `Stack<DonCard>` | Privada (Oculta) | Deve conter exatamente 10 cartas no início. |
| **Hand** | `List<GameCard>` | Privada (Dono vê) | Sem limite de tamanho máximo de cartas na mão. |
| **LifeArea** | `Stack<GameCard>` | Privada (Oculta) | Definida pelo valor de `Life` do Líder escolhido. |
| **CharacterArea**| `List<Character>` | Pública (Mesa) | Limite estrito de **no máximo 5** personagens em campo. |
| **StageArea** | `Stage?` (Opcional)| Pública (Mesa) | Limite estrito de **no máximo 1** palco ativo por vez. |
| **DonArea** | `List<DonCard>` | Pública (Mesa) | Onde os Dons ficam para gerar mana ou serem anexados. |
| **Trash** | `List<GameCard>` | Pública (Descarte) | Cartas usadas ou destruídas. A ordem de descarte não importa. |