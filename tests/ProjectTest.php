<?php

namespace App\Tests;

use App\Project;
use PHPUnit\Framework\TestCase;

class ProjectTest extends TestCase
{
    public function testProject(): void
    {
        $project = new Project();

        $this->assertSame(
            'Oh Hi!',
            $project->getString(),
        );
    }
}
