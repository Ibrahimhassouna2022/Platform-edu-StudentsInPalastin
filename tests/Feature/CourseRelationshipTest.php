<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Course;
use App\Models\Unit;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Student;
use App\Models\Subscription;
use App\Models\QuizAttempt;

class CourseRelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_course_with_units()
    {
        // 1. Create a course
        $course = Course::create([
            'title' => 'Advanced PHP Course',
            'description' => 'This is an advanced PHP course',
            'price' => 150.00,
            'videos_count' => 15,
            'image' => 'courses/php.jpg'
        ]);

        // 2. Verify course creation
        $this->assertDatabaseHas('courses', [
            'title' => 'Advanced PHP Course',
            'price' => 150.00
        ]);

        // 3. Create a unit for the course
        $unit = Unit::create([
            'course_id' => $course->id,
            'title' => 'Unit 1: Advanced Concepts',
            'order' => 1
        ]);

        // 4. Verify relationship between course and unit
        $this->assertEquals($course->id, $unit->course_id);
        $this->assertInstanceOf(Unit::class, $course->units->first());
    }

    public function test_it_can_create_lessons_in_unit()
    {
        // 1. Create course and unit using direct creation
        $course = Course::create([
            'title' => 'Test Course',
            'description' => 'Test Description',
            'price' => 100.00,
            'videos_count' => 10,
            'image' => 'test.jpg'
        ]);

        $unit = Unit::create([
            'course_id' => $course->id,
            'title' => 'Test Unit',
            'order' => 1
        ]);

        // 2. Create lessons
        $lesson1 = Lesson::create([
            'unit_id' => $unit->id,
            'title' => 'Introduction to OOP',
            'duration_minutes' => 45,
            'order' => 1,
            'is_free' => true
        ]);

        $lesson2 = Lesson::create([
            'unit_id' => $unit->id,
            'title' => 'Classes and Objects',
            'duration_minutes' => 60,
            'order' => 2,
            'is_free' => false
        ]);

        // 3. Verify lessons creation
        $this->assertCount(2, $unit->lessons);
        $this->assertEquals('Introduction to OOP', $lesson1->title);
        $this->assertTrue($lesson1->is_free);
        $this->assertFalse($lesson2->is_free);
    }

    public function test_it_can_create_quiz_with_questions()
    {
        // 1. Create course and quiz
        $course = Course::create([
            'title' => 'Test Course',
            'description' => 'Test Description',
            'price' => 100.00,
            'videos_count' => 10,
            'image' => 'test.jpg'
        ]);

        $quiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'Unit 1 Quiz',
            'description' => 'This is a quiz for unit 1',
            'passing_grade' => 70
        ]);

        // 2. Create questions for the quiz
        $question1 = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'What are the advantages of OOP?',
            'question_type' => 'MCQ'
        ]);

        $question2 = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'PHP is an interpreted language, not compiled',
            'question_type' => 'True/False'
        ]);

        // 3. Create answers for questions
        $answer1 = Answer::create([
            'question_id' => $question1->id,
            'option_text' => 'Encapsulation',
            'is_correct' => true
        ]);

        $answer2 = Answer::create([
            'question_id' => $question1->id,
            'option_text' => 'Spaghetti code',
            'is_correct' => false
        ]);

        // 4. Verify relationships
        $this->assertCount(2, $quiz->questions);
        $this->assertCount(2, $question1->answers);
        $this->assertEquals('MCQ', $question1->question_type);
        $this->assertTrue($answer1->is_correct);
        $this->assertFalse($answer2->is_correct);
    }

    public function test_it_can_create_student_with_subscription()
    {
        // 1. Create course and student
        $course = Course::create([
            'title' => 'Test Course',
            'description' => 'Test Description',
            'price' => 100.00,
            'videos_count' => 10,
            'image' => 'test.jpg'
        ]);

        $student = Student::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '123456789',
            'password' => bcrypt('password'),
            'sideName' => 'John',
            'statues' => 'active'
        ]);

        // 2. Create subscription
        $subscription = Subscription::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'amount' => 150.00,
            'status' => 'completed',
            'start_date' => now(),
            'end_date' => now()->addMonths(6)
        ]);

        // 3. Verify relationships
        $this->assertInstanceOf(Subscription::class, $student->subscriptions->first());
        $this->assertInstanceOf(Student::class, $subscription->student);
        $this->assertInstanceOf(Course::class, $subscription->course);
        $this->assertTrue($student->hasActiveSubscription($course->id));
    }

    public function test_it_can_test_quiz_attempt_relationships()
    {
        // 1. Create necessary models
        $course = Course::create([
            'title' => 'Test Course',
            'description' => 'Test Description',
            'price' => 100.00,
            'videos_count' => 10,
            'image' => 'test.jpg'
        ]);

        $student = Student::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '123456789',
            'password' => bcrypt('password'),
            'sideName' => 'John',
            'statues' => 'active'
        ]);

        $quiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'Test Quiz',
            'description' => 'Test Quiz Description',
            'passing_grade' => 70
        ]);

        // 2. Create quiz attempt
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'score' => 80,
            'status' => 'passed'
        ]);

        // 3. Verify relationships
        $this->assertEquals($quiz->id, $attempt->quiz_id);
        $this->assertEquals($student->id, $attempt->student_id);
        $this->assertEquals('passed', $attempt->status);
        $this->assertEquals(80, $attempt->score);
    }
}