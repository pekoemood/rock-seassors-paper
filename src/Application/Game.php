<?php

declare(strict_types=1);

namespace Rps\Application;

use Rps\Domain\Cpu;
use Rps\Domain\Judge;
use Rps\Domain\Player;
use Rps\Application\InputInterface;
use Rps\Application\ViewInterface;

class Game 
{
  private const EXIT = 2;

  public function __construct(
    private readonly Cpu $cpu,
    private readonly InputInterface $input,
    private readonly ViewInterface $view,
  )
  {}

  public function run(): void 
  {
    while(true) {
      $this->view->choiceHandView();
      $choiceNumber = $this->input->readNumber();
      $player = Player::createPlayerHand($choiceNumber);
      $result = Judge::check($player->getHand(), $this->cpu->getHand());
      $this->view->resultView($result);
      $choiceContinue = $this->input->readNumber();
      if ($choiceContinue === self::EXIT) return;
    } 
  }
}