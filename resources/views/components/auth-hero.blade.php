<div class="relative w-full lg:w-[52%] min-h-[460px] lg:min-h-[580px] rounded-[32px] overflow-hidden flex flex-col justify-between p-6 shadow-2xl select-none border border-slate-700/50">
    <!-- Background Hero Image (IT Workspace & Developers) -->
    <img 
        src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=80" 
        alt="IT Department Team" 
        class="absolute inset-0 w-full h-full object-cover object-center scale-105"
    />
    <!-- Tech Cyber Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/40 to-blue-950/40 mix-blend-multiply"></div>
    <div class="absolute inset-0 bg-gradient-to-tr from-blue-900/30 via-transparent to-cyan-500/20"></div>

    <!-- Close Button (X) -->
    <a href="/" class="absolute top-4 right-4 z-30 w-8 h-8 rounded-full bg-slate-900/80 hover:bg-slate-800 text-slate-300 hover:text-white flex items-center justify-center shadow-lg border border-slate-700/60 backdrop-blur-md transition-all active:scale-95" title="Back to Home">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </a>

    <!-- Top Floating IT Status Notes -->
    <div class="relative z-20 flex flex-col items-start gap-2 pt-2">
        <!-- Main Tech Cyan/Blue Note -->
        <div class="bg-gradient-to-r from-cyan-500 to-blue-600 text-white px-4 py-2.5 rounded-2xl shadow-xl shadow-cyan-500/20 border border-cyan-300/40 min-w-[190px] backdrop-blur-md">
            <div class="flex items-center justify-between gap-4">
                <span class="text-[11px] font-bold tracking-tight flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                    IT Sprint & Deploy
                </span>
                <span class="text-[9px] bg-white/20 px-1.5 py-0.5 rounded font-mono">v2.4</span>
            </div>
            <p class="text-[9px] text-cyan-100 mt-1 font-medium">09:30am - 10:00am • Lab 402</p>
        </div>

        <!-- Secondary Dark Tech Badge -->
        <div class="bg-slate-950/85 text-cyan-300 text-[9px] font-mono font-medium px-3.5 py-1.5 rounded-xl backdrop-blur-md shadow-lg ml-4 border border-cyan-500/30 flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
            <span>Docker • Nginx • MySQL : Online</span>
        </div>
    </div>

    <!-- Floating Circular IT Engineers on Right -->
    <div class="absolute right-6 top-1/2 -translate-y-8 z-20 flex flex-col items-center">
        <div class="relative w-16 h-16">
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&h=120&q=80" 
                 class="absolute top-0 left-0 w-8 h-8 rounded-full object-cover ring-2 ring-cyan-400 shadow-lg shadow-cyan-500/30" alt="Engineer 1">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&h=120&q=80" 
                 class="absolute top-3 right-0 w-7 h-7 rounded-full object-cover ring-2 ring-blue-400 shadow-lg" alt="Engineer 2">
            <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=120&h=120&q=80" 
                 class="absolute bottom-0 left-2 w-7 h-7 rounded-full object-cover ring-2 ring-indigo-400 shadow-lg" alt="Engineer 3">
        </div>
    </div>

    <!-- Bottom Widgets Area -->
    <div class="relative z-20 flex flex-col sm:flex-row items-stretch sm:items-end gap-3 pt-24">
        <!-- Daily IT Standup Card -->
        <div class="bg-slate-900/90 backdrop-blur-md rounded-2xl p-3 shadow-2xl border border-slate-700/80 min-w-[155px] flex-shrink-0 text-white">
            <div class="flex items-center justify-between text-[11px] font-bold text-slate-100">
                <span class="flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                    IT Daily Sync
                </span>
                <span class="text-[9px] text-emerald-400 font-mono">LIVE</span>
            </div>
            <p class="text-[9px] text-slate-400 mt-0.5">10:00am - 10:30am</p>
            <div class="flex -space-x-1.5 mt-2">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=80&h=80&q=80" class="w-5 h-5 rounded-full object-cover ring-1 ring-slate-800" alt="Staff">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=80&h=80&q=80" class="w-5 h-5 rounded-full object-cover ring-1 ring-slate-800" alt="Staff">
                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=80&h=80&q=80" class="w-5 h-5 rounded-full object-cover ring-1 ring-slate-800" alt="Staff">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=80&h=80&q=80" class="w-5 h-5 rounded-full object-cover ring-1 ring-slate-800" alt="Staff">
            </div>
        </div>

        <!-- Glassmorphism IT Schedule Strip -->
        <div class="flex-1 bg-slate-950/60 backdrop-blur-md border border-cyan-500/30 rounded-2xl p-3 text-white shadow-2xl overflow-hidden">
            <div class="grid grid-cols-7 text-center text-[9px] text-cyan-200/80 font-mono mb-1">
                <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
            </div>
            <div class="grid grid-cols-7 text-center text-xs font-mono font-bold tracking-tight text-white">
                <span>22</span><span>23</span><span class="text-cyan-400 bg-cyan-950/80 rounded py-0.5 border border-cyan-500/40">24</span><span>25</span><span>26</span><span>27</span><span>28</span>
            </div>
            <!-- Tech Accent Line -->
            <div class="mt-2 h-2.5 w-full bg-gradient-to-r from-cyan-500/40 via-blue-500/40 to-indigo-500/40 rounded-full overflow-hidden">
                <div class="h-full w-2/3 bg-cyan-400 rounded-full animate-pulse"></div>
            </div>
        </div>
    </div>
</div>
