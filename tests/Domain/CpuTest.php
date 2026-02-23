<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Rps\Domain\Cpu;
use Rps\Domain\Hand;

class CpuTest extends TestCase
{
  public function test_引数に応じた手を返す(): void
  {
    $hand = new Cpu(Hand::ROCK);
    $this->assertSame(Hand::ROCK, $hand->getHand());
  }

  public function test_引数が空の場合はランダムな手を返す(): void
  {
    $hand = new Cpu();
    $this->assertContains($hand->getHand(), Hand::cases());
  }
}