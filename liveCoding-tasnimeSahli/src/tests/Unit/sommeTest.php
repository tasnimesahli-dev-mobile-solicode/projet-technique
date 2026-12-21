<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\CalculatriceService;

class sommeTest extends TestCase
{
    public function test_somme():void {
        $calculatrice=new CalculatriceService();
        $x=10;
        $y=5;
        $resultat=$calculatrice->somme($x , $y);
        $this->assertEquals(15 , $resultat);
    }
}
