<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-[#1e293b] to-slate-900 relative overflow-hidden px-6">
        
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-emerald-500/5 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-blue-500/5 rounded-full blur-[120px]"></div>

        <div class="w-full max-w-4xl bg-slate-950/40 backdrop-blur-2xl border border-white/5 shadow-2xl rounded-[2.5rem] overflow-hidden flex flex-row relative z-10">
            
            <div class="w-[45%] p-12 flex flex-col justify-center items-center text-center border-r border-white/5">
                <h1 class="text-6xl font-black tracking-tighter text-white uppercase italic">
                    RYNA <span class="text-emerald-500 not-italic">POS</span>
                </h1>
                <p class="text-slate-500 text-[12px] font-black uppercase tracking-[0.3em] mt-4">Terminal Authentication</p>
                <div class="mt-8 h-1 w-10 bg-emerald-500/20 rounded-full"></div>
            </div>

            <div class="w-[55%] p-16 bg-emerald-500 flex flex-col justify-center">
                <form method="POST" action="{{ route('login') }}" class="space-y-8">
                    @csrf

                    <div>
                        <label class="block text-[15px] font-black text-slate-900 uppercase tracking-widest mb-3 ml-1">USERNAME</label>
                        <input id="username" type="text" name="username" required autofocus 
                            class="w-full bg-white border-transparent text-slate-900 placeholder-slate-400 font-bold rounded-2xl py-4.5 px-6 focus:bg-white focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 transition-all outline-none" 
                            placeholder="ADMIN-ID" />
                    </div>

                    <div>
                        <label class="block text-[15px] font-black text-slate-900 uppercase tracking-widest mb-3 ml-1">PASSWORD</label>
                        <input id="password" type="password" name="password" required 
                            class="w-full bg-white border-transparent text-slate-900 placeholder-slate-400 font-bold rounded-2xl py-4.5 px-6 focus:bg-white focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 transition-all outline-none" 
                            placeholder="••••••••" />
                    </div>

                    <div>
                        <label class="block text-[15px] font-black text-slate-900 uppercase tracking-widest mb-3 ml-1">SHOP/BRANCH</label>
                        <input id="branch" type="text" name="branch" required 
                            class="w-full bg-white border-transparent text-slate-900 placeholder-slate-400 font-bold rounded-2xl py-4.5 px-6 focus:bg-white focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 transition-all outline-none" 
                            placeholder="ENTER BRANCH" />
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-slate-900 hover:bg-black text-emerald-500 font-black py-5 rounded-2xl shadow-xl transition-all active:scale-95 uppercase tracking-[0.2em] text-lg">
                            LOGIN
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <p class="absolute bottom-10 flex items-center justify-center text-slate-400 text-[13px] font-black uppercase tracking-[0.4em]">
            &copy; 2026 RYNA POS SYSTEM MALAYSIA
        </p>
    </div>
</x-guest-layout>