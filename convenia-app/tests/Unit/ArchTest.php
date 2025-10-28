<?php

declare(strict_types = 1);
ini_set('memory_limit', '512M');

arch()
    ->expect('App')
    ->not
    ->toUse(['die', 'dd', 'dump']);
