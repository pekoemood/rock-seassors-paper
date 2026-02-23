<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Rps\Domain\Hand;

class HandTest extends TestCase
{
  public function test_1でグーを返す(): void
  {
    $hand = Hand::fromNumber(1);
    $this->assertSame(Hand::ROCK, $hand);
  }

  public function test_2でチョキを返す(): void
  {
    $hand = Hand::fromNumber(2);
    $this->assertSame(Hand::SCISSORS, $hand);
  }

    public function test_3でパーを返す(): void
  {
    $hand = Hand::fromNumber(3);
    $this->assertSame(Hand::PAPER, $hand);
  }

  public function test_無効な数字はエラーを返す(): void
  {
    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage('無効な数字: ' . 4);
    $hand = Hand::fromNumber(4);
  }
}