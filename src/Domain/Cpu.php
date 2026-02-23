<?php

declare(strict_types=1);

namespace Rps\Domain;

use Exception;

class Cpu 
{
  private readonly Hand $hand;

  public function __construct(?Hand $hand = null)
  {
    $this->hand = $hand ?? Hand::fromNumber(rand(1, 3));
  }

  public function getHand(): Hand
  {
    return $this->hand;
  }
}