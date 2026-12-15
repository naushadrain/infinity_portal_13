<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\StaffSatisfaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Public staff satisfaction survey: /surveys/staff/Perth and /surveys/staff/Victoria.
 * Answers are stored as the numeric keys from config/settings.php so the
 * admin list (/surveys/staff) shows the matching labels.
 */
class StaffSatisfyController extends Controller
{
    /** Question field => [question text, config/settings.php key]. */
    public const QUESTIONS = [
        'enjoy_working'                 => ['How much do you enjoy working at Infinite Ability?', 'enjoy_working'],
        'satisfied_career_growth'       => ['How satisfied are you with your opportunities for career growth?', 'satisfied_career_growth'],
        'responsibility_match_strength' => ['How well do your responsibilities match your strengths?', 'match_strengths'],
        'work_life_balance'             => ['How satisfied are you with your work-life balance?', 'work_life_balance'],
        'comfortable_feel'              => ['How comfortable do you feel voicing your opinions and concerns?', 'comfortable_voicing'],
        'feel_stressed'                 => ['How often do you feel stressed at work?', 'feel_stressed_work'],
        'meaningful_work'               => ['How meaningful is your work to you?', 'meaningful_work'],
    ];

    public function index(string $city)
    {
        return view('public-form.staffsatisfy', [
            'city'      => $city,
            'questions' => self::QUESTIONS,
        ]);
    }

    public function store(Request $request, string $city)
    {
        $rules = [];
        foreach (self::QUESTIONS as $field => [, $configKey]) {
            $rules[$field] = ['required', 'integer', Rule::in(array_keys(config("settings.$configKey", [])))];
        }
        $rules['training_rating'] = ['required', 'integer', 'min:1', 'max:10'];
        $rules['suggestions']     = ['nullable', 'string', 'max:1000'];

        $validated = $request->validate($rules, [
            'required' => 'Please answer this question.',
        ]);

        StaffSatisfaction::create($validated + ['city_name' => $city]);

        ActivityLog::record(
            'staff.survey.submitted',
            'Staff satisfaction survey submitted (City: ' . $city . ')',
            $request->ip(),
            null,
            'Guest'
        );

        return redirect()->route('surveys.staff.public.create', $city)
            ->with('success', 'Thank you! Your survey has been submitted.');
    }
}
