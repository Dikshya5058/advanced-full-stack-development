<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WorkshopFiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_respects_ownership_and_matches_by_name(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $attributes = ['duration' => 2, 'fee' => 100, 'difficulty' => 'Easy'];
        $course = $owner->courses()->create(['name' => 'Laravel Basics'] + $attributes);
        $private = $other->courses()->create(['name' => 'Laravel Advanced'] + $attributes);
        $owner->courses()->create(['name' => 'PHP Basics'] + $attributes);

        $this->getJson('/courses/search')->assertUnauthorized();
        $this->actingAs($owner)->get('/courses')->assertOk()->assertSee('Laravel Basics')->assertDontSee('Laravel Advanced');
        $this->getJson('/courses/search?search=laravel')->assertOk()->assertJsonCount(1, 'courses')->assertJsonPath('courses.0.id', $course->id);
        $this->getJson('/courses/search?search=impossible')->assertExactJson(['courses' => []]);
        $this->getJson('/courses/search?search=')->assertJsonCount(2, 'courses');
        $this->get(route('courses.show', $private))->assertForbidden();
        $this->actingAs($admin)->getJson('/courses/search?search=Laravel')->assertJsonCount(2, 'courses');
    }

    public function test_student_page_and_paginated_search(): void
    {
        for ($number = 1; $number <= 13; $number++) {
            Student::create([
                'name' => $number <= 12 ? "John $number" : 'Jane',
                'email' => "student$number@example.test",
                'phone' => '123456789',
            ]);
        }

        $this->getJson('/students/data')->assertUnauthorized();
        $this->actingAs(User::factory()->create());

        DB::enableQueryLog();
        $this->get('/students')->assertOk()->assertSee('data-pagination')->assertDontSee('John 1');
        $this->assertEmpty(array_filter(DB::getQueryLog(), fn (array $entry) => str_contains($entry['query'], '"students"')));

        $this->getJson('/students/data')->assertOk()->assertJsonCount(5, 'students')->assertJsonPath('current_page', 1)->assertJsonPath('last_page', 3);
        $this->getJson('/students/data?search=john&page=2')->assertOk()->assertJsonCount(5, 'students')->assertJsonPath('current_page', 2)->assertJsonPath('last_page', 3);
        $this->getJson('/students/data?search=jane&page=99')->assertOk()->assertJsonCount(1, 'students')->assertJsonPath('students.0.name', 'Jane')->assertJsonPath('current_page', 1);
        $this->getJson('/students/data?search=impossible')->assertExactJson(['students' => [], 'current_page' => 1, 'last_page' => 1, 'total' => 0, 'per_page' => 5]);
    }
}
