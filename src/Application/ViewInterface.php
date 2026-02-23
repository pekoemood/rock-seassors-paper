<?php

declare(strict_types=1);

namespace Rps\Application;

use Rps\Domain\Judge;

Interface ViewInterface
{
  public function choiceHandView(): void;
  public function drawView(Judge $draw): void;
  public function resultView(Judge $result): void;
  public function continueView(): void;
}