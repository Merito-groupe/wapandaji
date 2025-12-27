<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<aside 
    x-data="{ open: true }" 
    :class="open ? 'w-64' : 'w-20'" 
    class="flex flex-col bg-[#0f172a] h-screen transition-all duration-300 ease-in-out sticky top-0 border-r border-white/10 z-50">
    
    <div class="flex items-center justify-between h-20 px-4 border-b border-white/5">
        <div class="flex items-center" x-show="open" x-transition:enter="delay-100 transition ease-out duration-200">
            <img src="/public/assets/img/logo.png" class="h-8 brightness-0 invert" alt="Wapandaji">
            <span class="ml-3 text-white font-black uppercase tracking-tighter text-sm">Wapandaji Admin</span>
        </div>
        <button @click="open = !open" class="p-2 rounded-xl bg-white/5 text-gray-400 hover:text-white hover:bg-[#b54d03] transition-colors mx-auto">
            <i class="fas" :class="open ? 'fa-angle-double-left' : 'fa-bars'"></i>
        </button>
    </div>

    <nav class="flex-grow mt-6 px-3 space-y-2 overflow-y-auto scrollbar-hide">
        
        <a href="/admin/dashboard.php" class="flex items-center p-3 rounded-xl text-white bg-[#b54d03]/20 border border-[#b54d03]/30 group transition-all">
            <div class="w-10 flex justify-center text-[#b54d03]">
                <i class="fas fa-th-large text-xl"></i>
            </div>
            <span x-show="open" class="ml-3 font-bold text-sm">Dashboard</span>
        </a>

        <div class="pt-4 pb-2 px-3" x-show="open">
            <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Gestion Contenu</span>
        </div>

        <a href="/admin/publications.php" class="flex items-center p-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-white group transition-all">
            <div class="w-10 flex justify-center">
                <i class="fas fa-layer-group text-xl group-hover:text-[#62b647]"></i>
            </div>
            <span x-show="open" class="ml-3 font-bold text-sm">Toutes les publications</span>
        </a>

        <a href="/admin/ajouter_publication.php" class="flex items-center p-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-white group transition-all">
            <div class="w-10 flex justify-center">
                <i class="fas fa-plus-circle text-xl group-hover:text-[#62b647]"></i>
            </div>
            <span x-show="open" class="ml-3 font-bold text-sm">Nouvelle Publication</span>
        </a>

        <div class="pt-4 pb-2 px-3" x-show="open">
            <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Système</span>
        </div>

        <a href="/admin/agents.php" class="flex items-center p-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-white group transition-all">
            <div class="w-10 flex justify-center">
                <i class="fas fa-users-cog text-xl group-hover:text-[#62b647]"></i>
            </div>
            <span x-show="open" class="ml-3 font-bold text-sm">Gestion Agents</span>
        </a>

    </nav>

    <div class="p-4 border-t border-white/5">
        <div class="flex items-center bg-white/5 p-2 rounded-2xl overflow-hidden">
            <div class="h-10 w-10 min-w-[40px] bg-[#62b647] rounded-xl flex items-center justify-center text-white font-black">
                <?= strtoupper(substr($_SESSION['agent_nom'] ?? 'A', 0, 1)) ?>
            </div>
            <div x-show="open" class="ml-3 truncate">
                <p class="text-xs text-white font-bold truncate"><?= htmlspecialchars($_SESSION['agent_nom'] ?? 'Agent') ?></p>
                <p class="text-[10px] text-gray-500 font-bold tracking-widest"><?= $_SESSION['agent_code'] ?? '000' ?></p>
            </div>
        </div>
        
        <a href="/admin/logout.php" class="mt-4 flex items-center p-3 text-red-400 hover:bg-red-500/10 rounded-xl transition-all">
            <div class="w-10 flex justify-center">
                <i class="fas fa-power-off"></i>
            </div>
            <span x-show="open" class="ml-3 text-xs font-black uppercase">Déconnexion</span>
        </a>
    </div>
</aside>