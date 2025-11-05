<?php

abstract class Wagon
{
    abstract public function symbol(): string;
}

class Passager extends Wagon
{
    public function symbol(): string
    {
        return '|OOOO|';
    }
}

abstract class Cargo extends Wagon
{

}

class CargoiVide extends Cargo
{
    public function symbol(): string
    {
        return '|____|';
    }
}

class CargoPlain extends Cargo
{
    public function symbol(): string
    {
        return '|^^^^|';
    }
}

class Restaurant extends Wagon
{

    public function symbol(): string
    {
        return '|hThT|';
    }
}

abstract class Head extends Wagon
{

}

class HeadDevant extends Head
{

    public function symbol(): string
    {
        return '<HHHH';
    }
}

class HeadArriere extends Head
{

    public function symbol(): string
    {
        return 'HHHH>';
    }
}

class Train implements \Iterator
{
    private array $wagons = [];

    private string $pattern;

    private int $position = 0;

    private bool $reverse = false;

    public function __construct(string $pattern)
    {
        if (preg_match('/^(H[PRC]*|[PRC]*H|H[PRC]*H)$/', $pattern) === 0) {
            throw new \Exception('Pattern not correct');
        }

        $this->position = 0;

        $this->reverse = false;

//        $this->doBuild($this->pattern = $pattern);
    }

    public function detachEnd(): static
    {
        $this->reverse = true;

        $this->rewind();

        if ($this->valid() && $this->current() instanceof HeadArriere) {
            \array_pop($this->wagons);
        }

        return $this;
    }

    public function detachHead(): static
    {
        $this->reverse = false;
        $this->rewind();

        if ($this->current() instanceof HeadDevant) {
            \array_shift($this->wagons);
        }

        return $this;
    }

    public function print(): void
    {
        $this->reverse = false;

        echo $this->getRepresentation() . PHP_EOL;
    }

    public function fill()
    {
        $this->reverse = false;
        $this->rewind();
        $found = false;

        do {
            if ($this->current() instanceof CargoiVide) {
                $this->wagons[$this->key()] = new CargoPlain();
                $found = true;
            }

            $this->next();
        } while ($this->valid() && false === $found);

        if (false === $found) {
            throw new \Exception('No empty Cargo found');
        }
    }

    public function getRepresentation(): string
    {
        $output = [];
        foreach ($this as $wagon) {
            $output [] = $wagon->symbol();
        }

        return \implode('::', $output);
    }

    //<editor-fold desc="Iterator Design Pattern">
    public function current(): mixed
    {
        return $this->wagons[$this->position];
    }

    public function next(): void
    {
        if (true === $this->reverse) {
            --$this->position;
        } else {
            ++$this->position;
        }
    }

    public function key(): mixed
    {
        return $this->position;
    }

    public function valid(): bool
    {
        return isset($this->wagons[$this->position]);
    }

    public function rewind(): void
    {
        if (true === $this->reverse) {
            $this->position = \count($this->wagons) - 1;
        } else {
            $this->position = 0;
        }
    }

    //</editor-fold>

//    private function doBuild(string $pattern): void
//    {
//        $letters = \str_split($pattern);
//
//        if ([] === $letters) {
//            return;
//        }
//
//        $i = 0;
//        $n = \count($letters);
//
//        while ($i < $n) {
//            if ($i === 0 && $letters[$i] === 'H') {
//                $this->addWagon(new HeadDevant());
//            } elseif ($i === $n - 1 && $letters[$i] === 'H') {
//                $this->addWagon(new HeadArriere());
//            } else {
//                switch ($letters[$i]) {
//                    case 'P' :
//                        $this->addWagon(new Passager());
//                        break;
//                    case 'R' :
//                        $this->addWagon(new Restaurant());
//                        break;
//                    case 'C' :
//                        $this->addWagon(new CargoiVide());
//                        break;
//                }
//            }
//            $i++;
//        }
//    }

    public function addWagon(Wagon $wagon): static
    {
        $this->wagons[] = $wagon;

        return $this;
    }
}


class TrainBuilder
{
    public static function build(string $pattern): Train
    {
        $letters = \str_split($pattern);

        $train = new Train($pattern);

        $i = 0;
        $n = \count($letters);

        while ($i < $n) {
            if ($i === 0 && $letters[$i] === 'H') {
                $train->addWagon(new HeadDevant());
            } elseif ($i === $n - 1 && $letters[$i] === 'H') {
                $train->addWagon(new HeadArriere());
            } else {
                switch ($letters[$i]) {
                    case 'P' :
                        $train->addWagon(new Passager());
                        break;
                    case 'R' :
                        $train->addWagon(new Restaurant());
                        break;
                    case 'C' :
                        $train->addWagon(new CargoiVide());
                        break;
                }
            }
            $i++;
        }

        return $train;
    }


}


//$train = new Train('HCCC');
$train = TrainBuilder::build('HCCC');
$train->print();

//$train->detachEnd();
//$train->print();

//$train->detachHead();
//$train->print();

$train->fill();
$train->print();

$train->fill();
$train->print();

$train->fill();
$train->print();

$train->fill();
