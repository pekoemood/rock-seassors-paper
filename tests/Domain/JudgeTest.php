<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Rps\Domain\Judge;
use Rps\Domain\Player;
use Rps\Domain\Cpu;
use Rps\Domain\Hand;

class JudgeTest extends TestCase
{
  public function test_勝ちを返す(): void
  {
    $player = new Player(Hand::ROCK);
    $cpu    = new Cpu(Hand::SCISSORS);
    $result = Judge::check($player->getHand(), $cpu->getHand());
    $this->assertSame(Judge::WIN, $result);
  }

  public function test_負けを返す(): void
  {
    $player = new Player(Hand::ROCK);
    $cpu = new Cpu(Hand::PAPER);
    $result = Judge::check($player->getHand(), $cpu->getHand());
    $this->assertSame(Judge::LOSE, $result);
  }

  public function test_引き分けを返す(): void
  {
    $player = new Player(Hand::ROCK);
    $cpu = new Cpu(Hand::ROCK);
    $result = Judge::check($player->getHand(), $cpu->getHand());
    $this->assertSame(Judge::DRAW, $result);
  }
}