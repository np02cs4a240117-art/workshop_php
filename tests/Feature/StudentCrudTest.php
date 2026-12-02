<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_be_created_and_validated(): void
    {
        $this->from('/students/create')
            ->post('/students', [
                'name' => 'Test Student',
                'email' => 'student@example.com',
                'phone' => '123456789',
                'address' => 'Test Address',
                'date_of_birth' => '2000-01-01',
            ])
            ->assertRedirect('/students');

        $this->assertDatabaseHas('students', [
            'name' => 'Test Student',
            'email' => 'student@example.com',
        ]);

        $this->from('/students/create')
            ->post('/students', ['name' => ''])
            ->assertSessionHasErrors(['name', 'email', 'phone']);
    }

    public function test_student_can_be_updated_and_deleted(): void
    {
        $student = Student::create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'phone' => '111111',
        ]);

        $this->put("/students/{$student->id}", [
            'name' => 'New Name',
            'email' => 'old@example.com',
            'phone' => '222222',
        ])->assertRedirect("/students/{$student->id}");

        $this->assertDatabaseHas('students', ['name' => 'New Name']);

        $this->delete("/students/{$student->id}")
            ->assertRedirect('/students');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
