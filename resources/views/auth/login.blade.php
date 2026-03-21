<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-slate-100 relative overflow-hidden px-6">

        <div class="w-full max-w-4xl shadow-2xl rounded-3xl overflow-hidden flex flex-row">

            {{-- LEFT PANEL - Midnight Indigo --}}
            <div class="w-[42%] p-10 flex flex-col justify-center" style="background-color: #1a1a2e;">

                {{-- RYNA + Logo + SME on one line --}}
                <div class="flex items-center gap-2 mb-3">
                    <span class="font-bold italic" style="color: #10b981; font-size: 32px;">RYNA</span>
                    <svg width="42" height="42" viewBox="0 0 48 48">
                        <polygon points="24,3 43,13.5 43,34.5 24,45 5,34.5 5,13.5" fill="#10b981"/>
                        <polygon points="24,10 36,17 36,31 24,38 12,31 12,17" fill="#1a1a2e"/>
                        <polygon points="24,16 31,20 31,28 24,32 17,28 17,20" fill="#10b981" opacity="0.4"/>
                        <text x="24" y="29" text-anchor="middle" fill="#ffffff" font-size="13" font-weight="600" font-family="sans-serif">R</text>
                    </svg>
                    <span class="font-bold italic" style="color: #ffffff; font-size: 32px;">SME</span>
                </div>

                <p class="font-bold uppercase tracking-widest mb-8"
                    style="color: #818cf8; font-size: 11px; letter-spacing: 0.2em;">
                    Back-office System
                </p>
                <div class="w-9 h-0.5 mb-6" style="background-color: #10b981;"></div>
                <p class="leading-relaxed" style="color: #c7d2fe; font-size: 14px; line-height: 1.7;">
                    Manage your branches, staff attendance and daily sales all in one place.
                </p>
            </div>

            {{-- RIGHT PANEL - Emerald Green --}}
            <div class="w-[58%] p-12 flex flex-col justify-center"
                style="background: linear-gradient(160deg, #d1fae5 0%, #a7f3d0 60%, #6ee7b7 100%);">

                <p class="font-bold mb-1" style="color: #064e3b; font-size: 22px;">Welcome back</p>
                <p class="text-sm mb-8" style="color: #059669;">Sign in to your account</p>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    @if($errors->any())
                    <div class="rounded-xl px-4 py-3 text-sm font-semibold"
                        style="background: rgba(255,255,255,0.5); color: #991b1b;">
                        {{ $errors->first() }}
                    </div>
                    @endif

                    <div>
                        <label class="block font-bold uppercase tracking-widest mb-2"
                            style="color: #065f46; font-size: 11px;">Username</label>
                        <input id="username" type="text" name="username" required autofocus
                            value="{{ old('username') }}"
                            class="w-full rounded-xl px-4 py-3 font-medium outline-none transition-all"
                            style="background: rgba(255,255,255,0.55); border: 1px solid rgba(255,255,255,0.8); color: #064e3b; font-size: 14px;"
                            placeholder="Enter username"/>
                    </div>

                    <div>
                        <label class="block font-bold uppercase tracking-widest mb-2"
                            style="color: #065f46; font-size: 11px;">Password</label>
                        <input id="password" type="password" name="password" required
                            class="w-full rounded-xl px-4 py-3 font-medium outline-none transition-all"
                            style="background: rgba(255,255,255,0.55); border: 1px solid rgba(255,255,255,0.8); color: #064e3b; font-size: 14px;"
                            placeholder="••••••••"/>
                    </div>

                    <div>
                        <label class="block font-bold uppercase tracking-widest mb-2"
                            style="color: #065f46; font-size: 11px;">Shop / Branch</label>
                        <input id="branch" type="text" name="branch" required
                            class="w-full rounded-xl px-4 py-3 font-medium outline-none transition-all"
                            style="background: rgba(255,255,255,0.55); border: 1px solid rgba(255,255,255,0.8); color: #064e3b; font-size: 14px;"
                            placeholder="Enter branch code"/>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full py-4 rounded-xl font-bold uppercase tracking-widest transition-all active:scale-95"
                            style="background-color: #1a1a2e; color: #10b981; font-size: 14px;"
                            onmouseover="this.style.background='rgba(255,255,255,0.3)'; this.style.color='#064e3b'; this.style.border='1px solid rgba(255,255,255,0.7)';"
                            onmouseout="this.style.background='#1a1a2e'; this.style.color='#10b981'; this.style.border='none';">
                            Login
                        </button>
                    </div>

                </form>

                <p class="text-center mt-8" style="color: #059669; font-size: 11px; opacity: 0.7;">
                    © 2026 RYNA SME System Malaysia
                </p>
            </div>

        </div>
    </div>
</x-guest-layout>