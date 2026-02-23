<?php

declare(strict_types=1);

namespace Rps\Domain;

class Player
{
  public function __construct(private readonly Hand $hand)
  {}

  public function getHand(): Hand
  {
    return $this->hand;
  }

  public static function createPlayerHand(int $number): Player
  {
    return new self(Hand::fromNumber($number));
  }
}