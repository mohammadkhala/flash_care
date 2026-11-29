@extends('public.layout')

@section('title', 'حذف الحساب')

@section('content')
    <div class="card">
        <h1>حذف حساب نبض</h1>
        <p>هذه الصفحة لحذف حسابك في تطبيقَي <strong>NABD - مريض</strong> و<strong>NABD - أخصائي</strong> (نبض).</p>
        <h2>من داخل التطبيق</h2>
        <p>الملف الشخصي ← «حذف الحساب نهائياً» ← أدخل كلمة المرور.</p>
        <h2>أو من هذه الصفحة</h2>
        <p>أدخل رقم هاتفك وكلمة المرور، وسيُحذف الحساب فوراً.</p>
        <h2>ما الذي يُحذف</h2>
        <p>الحساب ورقم الهاتف والملف الشخصي، والمواعيد، والمحادثات والرسائل، والبرامج المنزلية والأهداف، والتقييمات والتعليقات، والوثائق المرفوعة، والإشعارات. وللأخصائي أيضاً: العيادات والجداول والريلز والمقالات والوثائق المهنية.</p>
        <p class="muted">الحذف نهائي ولا يمكن التراجع عنه. قد يحتفظ الأخصائي بسجلاته المالية الخاصة (فواتير ودفعات) دون ربطها بحسابك.</p>
    </div>

    <div class="card en" dir="ltr">
        <h1>Delete your NABD account</h1>
        <p>This page deletes your account in the <strong>NABD - Patient</strong> and <strong>NABD - Therapist</strong> apps.</p>
        <p><strong>In the app:</strong> Profile → "Delete Account Permanently" → enter your password. <strong>Or here:</strong> enter your phone number and password below; the account is deleted immediately.</p>
        <p><strong>Deleted:</strong> your account, phone number and profile, appointments, conversations and messages, home programs and goals, reviews and comments, uploaded documents and notifications. For therapists also clinics, schedules, reels, articles and professional documents.</p>
        <p class="muted">Deletion is permanent. A therapist may keep their own financial records (invoices, payments) without a link to your account.</p>
    </div>

    <div class="card">
        @if(session('deleted'))
            <div class="alert ok">تم حذف الحساب نهائياً. — Your account has been permanently deleted.</div>
        @endif
        @if($errors->any())
            <div class="alert err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('delete-account.submit') }}">
            @csrf
            <label for="type">نوع الحساب · Account type</label>
            <select id="type" name="type" required>
                <option value="patient" @selected(old('type') === 'patient')>مريض · Patient</option>
                <option value="therapist" @selected(old('type') === 'therapist')>أخصائي · Therapist</option>
            </select>

            <label for="phone">رقم الهاتف · Phone number</label>
            <div class="row" dir="ltr">
                <select name="phone_country_code" aria-label="Country code">
                    @foreach(['+970', '+972'] as $code)
                        <option value="{{ $code }}" @selected(old('phone_country_code', '+970') === $code)>{{ $code }}</option>
                    @endforeach
                </select>
                <input id="phone" name="phone" type="tel" inputmode="numeric" value="{{ old('phone') }}" placeholder="599000000" required>
            </div>

            <label for="password">كلمة المرور · Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>

            <label class="check">
                <input type="checkbox" name="confirm" value="1" required>
                <span>أفهم أن الحذف نهائي ولا يمكن التراجع عنه. · I understand this is permanent.</span>
            </label>

            <button type="submit">حذف الحساب نهائياً · Delete account</button>
        </form>
    </div>
@endsection
