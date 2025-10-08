<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;
use App\Models\Question;
use App\Models\Answer;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Bölüm 1: Temel İngilizce
        $section1 = Section::create([
            'title' => 'Temel İngilizce',
            'description' => 'Günlük Konuşma ve Temel Kelimeler',
            'level' => 'beginner'
        ]);

        $question1 = Question::create([
            'section_id' => $section1->id,
            'question_text' => 'What is the Turkish translation of "Hello"?'
        ]);
        Answer::create(['question_id' => $question1->id, 'answer_text' => 'Merhaba', 'is_correct' => true]);
        Answer::create(['question_id' => $question1->id, 'answer_text' => 'Güle güle', 'is_correct' => false]);
        Answer::create(['question_id' => $question1->id, 'answer_text' => 'Teşekkürler', 'is_correct' => false]);

        $question2 = Question::create([
            'section_id' => $section1->id,
            'question_text' => 'How do you say "Teşekkürler" in English?'
        ]);
        Answer::create(['question_id' => $question2->id, 'answer_text' => 'Thanks', 'is_correct' => true]);
        Answer::create(['question_id' => $question2->id, 'answer_text' => 'Sorry', 'is_correct' => false]);
        Answer::create(['question_id' => $question2->id, 'answer_text' => 'Please', 'is_correct' => false]);

        $question3 = Question::create([
            'section_id' => $section1->id,
            'question_text' => 'What does "Goodbye" mean in Turkish?'
        ]);
        Answer::create(['question_id' => $question3->id, 'answer_text' => 'Güle güle', 'is_correct' => true]);
        Answer::create(['question_id' => $question3->id, 'answer_text' => 'Merhaba', 'is_correct' => false]);
        Answer::create(['question_id' => $question3->id, 'answer_text' => 'İyi günler', 'is_correct' => false]);

        $question4 = Question::create([
            'section_id' => $section1->id,
            'question_text' => 'How do you say "Günaydın" in English?'
        ]);
        Answer::create(['question_id' => $question4->id, 'answer_text' => 'Good morning', 'is_correct' => true]);
        Answer::create(['question_id' => $question4->id, 'answer_text' => 'Good night', 'is_correct' => false]);
        Answer::create(['question_id' => $question4->id, 'answer_text' => 'Good afternoon', 'is_correct' => false]);

        $question5 = Question::create([
            'section_id' => $section1->id,
            'question_text' => 'What is "Please" in Turkish?'
        ]);
        Answer::create(['question_id' => $question5->id, 'answer_text' => 'Lütfen', 'is_correct' => true]);
        Answer::create(['question_id' => $question5->id, 'answer_text' => 'Teşekkürler', 'is_correct' => false]);
        Answer::create(['question_id' => $question5->id, 'answer_text' => 'Özür dilerim', 'is_correct' => false]);

        // Bölüm 2: Renkler
        $section2 = Section::create([
            'title' => 'Renkler',
            'description' => 'İngilizce Renkler',
            'level' => 'beginner'
        ]);

        $q1 = Question::create([
            'section_id' => $section2->id,
            'question_text' => 'What color is the sky?'
        ]);
        Answer::create(['question_id' => $q1->id, 'answer_text' => 'Blue', 'is_correct' => true]);
        Answer::create(['question_id' => $q1->id, 'answer_text' => 'Green', 'is_correct' => false]);
        Answer::create(['question_id' => $q1->id, 'answer_text' => 'Red', 'is_correct' => false]);

        $q2 = Question::create([
            'section_id' => $section2->id,
            'question_text' => 'What color is grass?'
        ]);
        Answer::create(['question_id' => $q2->id, 'answer_text' => 'Green', 'is_correct' => true]);
        Answer::create(['question_id' => $q2->id, 'answer_text' => 'Yellow', 'is_correct' => false]);
        Answer::create(['question_id' => $q2->id, 'answer_text' => 'Brown', 'is_correct' => false]);

        $q3 = Question::create([
            'section_id' => $section2->id,
            'question_text' => 'What is "Kırmızı" in English?'
        ]);
        Answer::create(['question_id' => $q3->id, 'answer_text' => 'Red', 'is_correct' => true]);
        Answer::create(['question_id' => $q3->id, 'answer_text' => 'Orange', 'is_correct' => false]);
        Answer::create(['question_id' => $q3->id, 'answer_text' => 'Pink', 'is_correct' => false]);

        $q4 = Question::create([
            'section_id' => $section2->id,
            'question_text' => 'What color is the sun?'
        ]);
        Answer::create(['question_id' => $q4->id, 'answer_text' => 'Yellow', 'is_correct' => true]);
        Answer::create(['question_id' => $q4->id, 'answer_text' => 'White', 'is_correct' => false]);
        Answer::create(['question_id' => $q4->id, 'answer_text' => 'Orange', 'is_correct' => false]);

        // Bölüm 3: Sayılar
        $section3 = Section::create([
            'title' => 'Sayılar',
            'description' => 'İngilizce Sayılar',
            'level' => 'beginner'
        ]);

        $s1 = Question::create([
            'section_id' => $section3->id,
            'question_text' => 'What comes after "nine"?'
        ]);
        Answer::create(['question_id' => $s1->id, 'answer_text' => 'Ten', 'is_correct' => true]);
        Answer::create(['question_id' => $s1->id, 'answer_text' => 'Eight', 'is_correct' => false]);
        Answer::create(['question_id' => $s1->id, 'answer_text' => 'Eleven', 'is_correct' => false]);

        $s2 = Question::create([
            'section_id' => $section3->id,
            'question_text' => 'What is "beş" in English?'
        ]);
        Answer::create(['question_id' => $s2->id, 'answer_text' => 'Five', 'is_correct' => true]);
        Answer::create(['question_id' => $s2->id, 'answer_text' => 'Four', 'is_correct' => false]);
        Answer::create(['question_id' => $s2->id, 'answer_text' => 'Six', 'is_correct' => false]);

        $s3 = Question::create([
            'section_id' => $section3->id,
            'question_text' => 'How many is "twenty"?'
        ]);
        Answer::create(['question_id' => $s3->id, 'answer_text' => '20', 'is_correct' => true]);
        Answer::create(['question_id' => $s3->id, 'answer_text' => '12', 'is_correct' => false]);
        Answer::create(['question_id' => $s3->id, 'answer_text' => '30', 'is_correct' => false]);

        $s4 = Question::create([
            'section_id' => $section3->id,
            'question_text' => 'What is 100 in English?'
        ]);
        Answer::create(['question_id' => $s4->id, 'answer_text' => 'One hundred', 'is_correct' => true]);
        Answer::create(['question_id' => $s4->id, 'answer_text' => 'One thousand', 'is_correct' => false]);
        Answer::create(['question_id' => $s4->id, 'answer_text' => 'Ten', 'is_correct' => false]);

        // Bölüm 4: Hayvanlar
        $section4 = Section::create([
            'title' => 'Hayvanlar',
            'description' => 'İngilizce Hayvan İsimleri',
            'level' => 'beginner'
        ]);

        $h1 = Question::create([
            'section_id' => $section4->id,
            'question_text' => 'What is "kedi" in English?'
        ]);
        Answer::create(['question_id' => $h1->id, 'answer_text' => 'Cat', 'is_correct' => true]);
        Answer::create(['question_id' => $h1->id, 'answer_text' => 'Dog', 'is_correct' => false]);
        Answer::create(['question_id' => $h1->id, 'answer_text' => 'Bird', 'is_correct' => false]);

        $h2 = Question::create([
            'section_id' => $section4->id,
            'question_text' => 'What animal says "moo"?'
        ]);
        Answer::create(['question_id' => $h2->id, 'answer_text' => 'Cow', 'is_correct' => true]);
        Answer::create(['question_id' => $h2->id, 'answer_text' => 'Sheep', 'is_correct' => false]);
        Answer::create(['question_id' => $h2->id, 'answer_text' => 'Pig', 'is_correct' => false]);

        $h3 = Question::create([
            'section_id' => $section4->id,
            'question_text' => 'What is "kuş" in English?'
        ]);
        Answer::create(['question_id' => $h3->id, 'answer_text' => 'Bird', 'is_correct' => true]);
        Answer::create(['question_id' => $h3->id, 'answer_text' => 'Fish', 'is_correct' => false]);
        Answer::create(['question_id' => $h3->id, 'answer_text' => 'Rabbit', 'is_correct' => false]);

        // Bölüm 5: Meyveler
        $section5 = Section::create([
            'title' => 'Meyveler',
            'description' => 'İngilizce Meyve İsimleri',
            'level' => 'beginner'
        ]);

        $m1 = Question::create([
            'section_id' => $section5->id,
            'question_text' => 'What is "elma" in English?'
        ]);
        Answer::create(['question_id' => $m1->id, 'answer_text' => 'Apple', 'is_correct' => true]);
        Answer::create(['question_id' => $m1->id, 'answer_text' => 'Orange', 'is_correct' => false]);
        Answer::create(['question_id' => $m1->id, 'answer_text' => 'Banana', 'is_correct' => false]);

        $m2 = Question::create([
            'section_id' => $section5->id,
            'question_text' => 'What fruit is yellow and curved?'
        ]);
        Answer::create(['question_id' => $m2->id, 'answer_text' => 'Banana', 'is_correct' => true]);
        Answer::create(['question_id' => $m2->id, 'answer_text' => 'Lemon', 'is_correct' => false]);
        Answer::create(['question_id' => $m2->id, 'answer_text' => 'Pineapple', 'is_correct' => false]);

        $m3 = Question::create([
            'section_id' => $section5->id,
            'question_text' => 'What is "üzüm" in English?'
        ]);
        Answer::create(['question_id' => $m3->id, 'answer_text' => 'Grapes', 'is_correct' => true]);
        Answer::create(['question_id' => $m3->id, 'answer_text' => 'Strawberry', 'is_correct' => false]);
        Answer::create(['question_id' => $m3->id, 'answer_text' => 'Cherry', 'is_correct' => false]);
    }
}
