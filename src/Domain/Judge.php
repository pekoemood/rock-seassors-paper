<?php

declare(strict_types=1);

namespace Rps\Domain;

enum Judge
{
  case WIN;
  case LOSE;
  case DRAW;

  public static function check(Hand $playerHand, Hand $cpuHand): Judge
  {
      return match(true) {
        $playerHand === Hand::PAPER    && $cpuHand === Hand::PAPER    => Judge::DRAW,
        $playerHand === Hand::PAPER    && $cpuHand === Hand::ROCK     => Judge::WIN,
        $playerHand === Hand::PAPER    && $cpuHand === Hand::SCISSORS => Judge::LOSE,
        $playerHand === Hand::SCISSORS && $cpuHand === Hand::PAPER    => Judge::WIN,
        $playerHand === Hand::SCISSORS && $cpuHand === Hand::ROCK     => Judge::LOSE,
        $playerHand === Hand::SCISSORS && $cpuHand === Hand::SCISSORS => Judge::DRAW,
        $playerHand === Hand::ROCK     && $cpuHand === Hand::PAPER    => Judge::LOSE,
        $playerHand === Hand::ROCK     && $cpuHand === Hand::ROCK     => Judge::DRAW,
        $playerHand === Hand::ROCK     && $cpuHand === Hand::SCISSORS => Judge::WIN,
      };
  }
}