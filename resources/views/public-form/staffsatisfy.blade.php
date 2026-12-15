<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Satisfaction Survey – {{ $city }}</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800">

    @include('public-form.partials._header')

    <section class="relative h-[350px] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://infiniteability.com.au/wp-content/uploads/2024/10/4.jpg" alt="Staff Satisfaction"
                class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="relative z-10 text-center px-4">
            <h1 class="text-white text-4xl md:text-6xl font-bold">Staff Satisfaction Survey</h1>
            <p class="text-white/90 mt-4 text-lg">{{ $city }} · We want to hear from our team</p>
        </div>
    </section>

    <main class="max-w-4xl mx-auto px-4 py-10">

        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-5 py-4">
                <i data-lucide="check-circle" class="w-5 h-5 shrink-0"></i>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl px-5 py-4 text-sm">
                <p class="font-semibold">Please answer all questions marked with *.</p>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 md:p-10">
            <h2 class="text-2xl font-bold mb-1">Your experience at Infinite Ability</h2>
            <p class="text-slate-500 mb-8 text-sm">
                This survey is anonymous. Please share your honest responses to the questions below.
            </p>

            <form method="POST" action="{{ route('surveys.staff.public.store', $city) }}" class="space-y-8">
                @csrf

                @foreach ($questions as $field => [$question, $configKey])
                    <fieldset>
                        <legend class="block font-semibold mb-3">
                            {{ $loop->iteration }}. {{ $question }} <span class="text-red-500">*</span>
                        </legend>
                        <div class="grid gap-2 sm:grid-cols-2">
                            @foreach (config("settings.$configKey", []) as $value => $label)
                                <label class="flex items-center gap-3 rounded-xl border px-4 py-3 cursor-pointer transition
                                    has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50
                                    {{ $errors->has($field) ? 'border-red-300' : 'border-slate-200 hover:border-slate-300' }}">
                                    <input type="radio" name="{{ $field }}" value="{{ $value }}" required
                                        class="accent-blue-600" @checked((string) old($field) === (string) $value)>
                                    <span class="text-sm">{{ ucfirst($label) }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error($field)
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </fieldset>
                @endforeach

                {{-- Training rating 1-10 --}}
                <fieldset>
                    <legend class="block font-semibold mb-1">
                        {{ count($questions) + 1 }}. How would you rate the training you have received? <span class="text-red-500">*</span>
                    </legend>
                    <p class="text-xs text-slate-500 mb-3">1 = very poor, 10 = excellent</p>
                    <div class="flex flex-wrap gap-2">
                        @for ($i = 1; $i <= 10; $i++)
                            <label class="cursor-pointer">
                                <input type="radio" name="training_rating" value="{{ $i }}" required class="peer sr-only"
                                    @checked((string) old('training_rating') === (string) $i)>
                                <span class="grid place-items-center w-11 h-11 rounded-xl border text-sm font-semibold transition
                                    peer-checked:bg-blue-600 peer-checked:border-blue-600 peer-checked:text-white
                                    peer-focus-visible:ring-2 peer-focus-visible:ring-blue-400
                                    {{ $errors->has('training_rating') ? 'border-red-300' : 'border-slate-200 hover:border-slate-400' }}">{{ $i }}</span>
                            </label>
                        @endfor
                    </div>
                    @error('training_rating')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div>
                    <label for="suggestions" class="block font-semibold mb-2">
                        {{ count($questions) + 2 }}. Any suggestions to make Infinite Ability a better place to work?
                    </label>
                    <textarea id="suggestions" name="suggestions" rows="4" maxlength="1000"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none text-sm resize-none"
                        placeholder="Optional">{{ old('suggestions') }}</textarea>
                    @error('suggestions')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-semibold">
                    Submit survey
                </button>
            </form>
        </div>
    </main>

    @include('public-form.partials._footer')

    <script>lucide.createIcons();</script>
</body>

</html>
