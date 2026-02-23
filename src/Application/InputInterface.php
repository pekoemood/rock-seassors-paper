<?php

declare(strict_types=1);

namespace Rps\Application;

Interface InputInterface 
{
  public function readNumber(): int;
}