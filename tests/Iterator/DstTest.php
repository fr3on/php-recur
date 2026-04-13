<?php

declare(strict_types=1);

namespace Fr3on\Recur\Tests\Iterator;

use PHPUnit\Framework\TestCase;
use Fr3on\Recur\Recur;
use DateTimeImmutable;
use DateTimeZone;

class DstTest extends TestCase
{
    /**
     * Test "Spring Forward" in New York.
     * In 2026, clocks spring forward on March 8 at 2:00 AM.
     */
    public function testSpringForwardNewYork(): void
    {
        $timezone = new DateTimeZone('America/New_York');
        $start = new DateTimeImmutable('2026-03-07 10:00:00', $timezone);
        
        $occurrences = Recur::daily()
            ->starting($start)
            ->count(3)
            ->take(3);

        $this->assertCount(3, $occurrences);
        
        // March 7: 10:00 AM EST (Offset -05:00)
        $this->assertEquals('2026-03-07 10:00:00', $occurrences[0]->format('Y-m-d H:i:s'));
        $this->assertEquals('-05:00', $occurrences[0]->format('P'));
        
        // March 8: 10:00 AM EDT (Offset -04:00) - Should still be 10:00 AM wall time
        $this->assertEquals('2026-03-08 10:00:00', $occurrences[1]->format('Y-m-d H:i:s'));
        $this->assertEquals('-04:00', $occurrences[1]->format('P'));
        
        // March 9: 10:00 AM EDT
        $this->assertEquals('2026-03-09 10:00:00', $occurrences[2]->format('Y-m-d H:i:s'));
        $this->assertEquals('-04:00', $occurrences[2]->format('P'));
    }

    /**
     * Test "Fall Back" in London.
     * In 2026, clocks fall back on October 25 at 2:00 AM.
     */
    public function testFallBackLondon(): void
    {
        $timezone = new DateTimeZone('Europe/London');
        $start = new DateTimeImmutable('2026-10-24 10:00:00', $timezone);
        
        $occurrences = Recur::daily()
            ->starting($start)
            ->count(3)
            ->take(3);

        $this->assertCount(3, $occurrences);
        
        // Oct 24: 10:00 AM BST (Offset +01:00)
        $this->assertEquals('2026-10-24 10:00:00', $occurrences[0]->format('Y-m-d H:i:s'));
        $this->assertEquals('+01:00', $occurrences[0]->format('P'));
        
        // Oct 25: 10:00 AM GMT (Offset +00:00)
        $this->assertEquals('2026-10-25 10:00:00', $occurrences[1]->format('Y-m-d H:i:s'));
        $this->assertEquals('+00:00', $occurrences[1]->format('P'));
    }
}
