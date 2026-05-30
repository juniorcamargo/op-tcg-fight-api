<?php

namespace OnePieceTCG\GameEngine\Domain\Aggregates\Match;

enum MatchStatus
{
    case Waiting;
    case InProgress;
    case Finished;
}
