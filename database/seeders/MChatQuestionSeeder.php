<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class MChatQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            // Page 1 (Q1–Q5)
            [1, 'If you point at something across the room, does your child look at it?', 'No', 1],
            [2, 'Have you ever wondered if your child might be deaf?', 'Yes', 1],
            [3, 'Does your child play pretend or make-believe?', 'No', 1],
            [4, 'Does your child like climbing on things?', 'No', 1],
            [5, 'Does your child make unusual finger movements near his or her eyes?', 'Yes', 1],

            // Page 2 (Q6–Q10)
            [6, 'Does your child point with one finger to ask for something or to get help?', 'No', 2],
            [7, 'Does your child point with one finger to show you something interesting?', 'No', 2],
            [8, 'Is your child interested in other children?', 'No', 2],
            [9, 'Does your child show you things by bringing them to you or holding them up for you to see—not to get help, but just to share?', 'No', 2],
            [10, 'Does your child respond when you call his or her name?', 'No', 2],

            // Page 3 (Q11–Q15)
            [11, 'When you smile at your child, does he or she smile back at you?', 'No', 3],
            [12, 'Does your child get upset by everyday noises?', 'Yes', 3],
            [13, 'Does your child walk?', 'No', 3],
            [14, 'Does your child look you in the eye when you are talking to him or her, playing with him or her, or dressing him or her?', 'No', 3],
            [15, 'Does your child try to copy what you do?', 'No', 3],

            // Page 4 (Q16–Q20)
            [16, 'If you turn your head to look at something, does your child look around to see what you are looking at?', 'No', 4],
            [17, 'Does your child try to get you to watch him or her?', 'No', 4],
            [18, 'Does your child understand when you tell him or her to do something?', 'No', 4],
            [19, 'If something new happens, does your child look at your face to see how you feel about it?', 'No', 4],
            [20, 'Does your child like movement activities?', 'No', 4],
        ];

        foreach ($questions as [$number, $text, $riskAnswer, $page]) {
            Question::create([
                'question_number' => $number,
                'question_text' => $text,
                'risk_answer' => $riskAnswer,
                'page_number' => $page,
            ]);
        }
    }
}