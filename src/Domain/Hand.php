<?php

declare(strict_types=1);

namespace Rps\Domain;

use InvalidArgumentException;

enum Hand {
  case ROCK;
  case SCISSORS;
  case PAPER;

  public static function fromNumber(int $number): Hand
  {
    return match($number) {
      1 => Hand::ROCK,
      2 => Hand::SCISSORS,
      3 => Hand::PAPER,
      default => throw new InvalidArgumentException('無効な数字: ' . $number)
    };
  }
}