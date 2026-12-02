<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_can_be_created(): void
    {
        $this->post('/courses', [
            'name' => 'Laravel Basics',
            'description' => 'Learn Laravel',
            'duration' => 8,
            'fee' => 299.50,
            'difficulty' => 'Easy',
            'is_active' => '1',
        ])->assertRedirect('/courses');

        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel Basics',
            'duration' => 8,
            'difficulty' => 'Easy',
            'is_active' => 1,
        ]);
    }

    public function test_course_requires_valid_fields(): void
    {
        $this->from('/courses/create')
            ->post('/courses', [
                'name' => '',
                'duration' => 0,
                'fee' => -1,
                'difficulty' => 'Unknown',
            ])
            ->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);
    }
}
