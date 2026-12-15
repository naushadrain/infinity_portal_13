<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CustomerSatisfaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Public customer survey: /surveys/customer/Perth and /surveys/customer/Victoria.
 * Answers are stored as the numeric keys from config/settings.php (1 = best),
 * the same keys the dashboard page /surveys/customer uses for its labels.
 */
class CustomerSatisfyController extends Controller
{
    /** Question field => [question text, config/settings.php key]. */
    public const QUESTIONS = [
        'overall_satisfy'   => ['How satisfied were you overall with the service provided by Infinite Ability?', 'overall_satisfaction_willingness'],
        'employee_behave'   => ['Overall, how satisfied are you with how professionally our employees behave?', 'employees_behave'],
        'resolving_ability' => ['How well does Infinite Ability resolve your concerns?', 'resolving_concerns'],
        'staff_will'        => ['How do you rate the staff for their willingness to help you?', 'overall_satisfaction_willingness'],
        'employees_explain' => ['How well do our employees explain information to you?', 'explain_info'],
        'rate_quality'      => ['How would you rate the quality of our services?', 'rate_quality_service'],
        'like_recommend'    => ['Would you recommend Infinite Ability to a friend or colleague?', 'recommend_friend_colleague'],
        'meet_needs'        => ['Overall, how well does Infinite Ability meet your needs?', 'meets_your_needs'],
    ];

    public function index(string $city)
    {
        return view('public-form.customersatisfy', [
            'city'      => $city,
            'questions' => self::QUESTIONS,
        ]);
    }

    public function store(Request $request, string $city)
    {
        $rules = ['suggestions' => ['nullable', 'string', 'max:1000']];
        foreach (self::QUESTIONS as $field => [, $configKey]) {
            $rules[$field] = ['required', 'integer', Rule::in(array_keys(config("settings.$configKey", [])))];
        }

        $validated = $request->validate($rules, [
            'required' => 'Please answer this question.',
        ]);

        CustomerSatisfaction::create($validated + ['city_name' => $city]);

        ActivityLog::record(
            'customer.survey.submitted',
            'Customer satisfaction survey submitted (City: ' . $city . ')',
            $request->ip(),
            null,
            'Guest'
        );

        return redirect()->route('surveys.customer.public.create', $city)
            ->with('success', 'Thank you for your feedback!');
    }
}
