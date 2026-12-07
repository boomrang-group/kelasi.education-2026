<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProfAI Studio — Assistant Pédagogique IA (Bêta)</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/favicon.png">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons (CDN fiable avec version fixe) -->
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            950: '#0a0f1d',
                            900: '#0f172a',
                            800: '#1e293b',
                            700: '#334155',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Personnalisation douce des barres de défilement */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Animations subtiles */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.35s ease-out forwards;
        }

        @keyframes pulseDot {
            0%, 80%, 100% { transform: scale(0.6); opacity: 0.4; }
            40% { transform: scale(1); opacity: 1; }
        }
        .typing-dot {
            animation: pulseDot 1.4s infinite ease-in-out both;
        }
        .typing-dot:nth-child(1) { animation-delay: -0.32s; }
        .typing-dot:nth-child(2) { animation-delay: -0.16s; }

        /* Styles spécifiques pour l'impression / Export PDF */
        @media print {
            body * {
                visibility: hidden;
            }
            #printable-area, #printable-area * {
                visibility: visible;
            }
            #printable-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 20px;
                background: white !important;
                color: black !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased overflow-hidden h-screen flex">

    <!-- Overlay mobile pour fermer la sidebar -->
    <div id="mobile-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-30 hidden lg:hidden transition-opacity"></div>

    <!-- ==================== BARRE LATÉRALE (SIDEBAR) ==================== -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-72 bg-navy-900 text-slate-200 flex flex-col justify-between transition-transform duration-300 -translate-x-full lg:translate-x-0 border-r border-slate-800 shadow-xl lg:shadow-none">
        
        <!-- Haut de la Sidebar -->
        <div class="p-4 flex flex-col gap-5 overflow-y-auto flex-1">
            <!-- Logo & Badge Bêta -->
            <div class="flex items-center justify-between px-1 pt-1">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-emerald-500 flex items-center justify-center text-white shadow-lg shadow-indigo-500/20">
                        <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-white tracking-tight text-base">ProfAI Studio</span>
                            <span class="px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 rounded-md">Bêta</span>
                        </div>
                        <p class="text-[11px] text-slate-400">Copilote Pédagogique</p>
                    </div>
                </div>
                <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white p-1.5 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Bouton Nouvelle Session -->
            <button onclick="startNewSession()" class="w-full flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 text-white font-medium py-2.5 px-4 rounded-xl transition-all shadow-md shadow-indigo-950/50 cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span class="text-sm">Nouvelle session</span>
            </button>

            <!-- Outils Pédagogiques Rapides (Templates) -->
            <div>
                <p class="px-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Outils Pédagogiques</p>
                <div class="space-y-1">
                    <button onclick="triggerTemplate('cours')" class="w-full flex items-center gap-3 px-3 py-2.5 text-left text-sm rounded-xl hover:bg-slate-800/80 text-slate-200 hover:text-white transition-colors group">
                        <span class="w-7 h-7 rounded-lg bg-indigo-500/15 text-indigo-400 group-hover:bg-indigo-500 group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                            <i data-lucide="book-open" class="w-4 h-4"></i>
                        </span>
                        <span class="truncate">Fiche de cours (APS/DAS)</span>
                    </button>

                    <button onclick="triggerTemplate('journal')" class="w-full flex items-center gap-3 px-3 py-2.5 text-left text-sm rounded-xl hover:bg-slate-800/80 text-slate-200 hover:text-white transition-colors group">
                        <span class="w-7 h-7 rounded-lg bg-emerald-500/15 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                            <i data-lucide="calendar-days" class="w-4 h-4"></i>
                        </span>
                        <span class="truncate">Journal de classe</span>
                    </button>

                    <button onclick="triggerTemplate('examen')" class="w-full flex items-center gap-3 px-3 py-2.5 text-left text-sm rounded-xl hover:bg-slate-800/80 text-slate-200 hover:text-white transition-colors group">
                        <span class="w-7 h-7 rounded-lg bg-amber-500/15 text-amber-400 group-hover:bg-amber-500 group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                            <i data-lucide="file-check-2" class="w-4 h-4"></i>
                        </span>
                        <span class="truncate">Examen & Barème</span>
                    </button>

                    <button onclick="triggerTemplate('synthese')" class="w-full flex items-center gap-3 px-3 py-2.5 text-left text-sm rounded-xl hover:bg-slate-800/80 text-slate-200 hover:text-white transition-colors group">
                        <span class="w-7 h-7 rounded-lg bg-sky-500/15 text-sky-400 group-hover:bg-sky-500 group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                        </span>
                        <span class="truncate">Résumer / Simplifier</span>
                    </button>
                </div>
            </div>

            <!-- Historique Récent -->
            <div class="pt-2 border-t border-slate-800/80">
                <p class="px-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Préparations Récentes</p>
                <div id="history-list" class="space-y-1">
                    <button onclick="loadSampleHistory('math')" class="w-full flex items-center gap-2.5 px-3 py-2 text-left text-xs rounded-xl hover:bg-slate-800/70 text-slate-300 hover:text-white transition-colors">
                        <i data-lucide="message-square" class="w-3.5 h-3.5 text-slate-500 shrink-0"></i>
                        <span class="truncate">Cours Mathématiques - Équations</span>
                    </button>
                    <button onclick="loadSampleHistory('journal')" class="w-full flex items-center gap-2.5 px-3 py-2 text-left text-xs rounded-xl hover:bg-slate-800/70 text-slate-300 hover:text-white transition-colors">
                        <i data-lucide="message-square" class="w-3.5 h-3.5 text-slate-500 shrink-0"></i>
                        <span class="truncate">Journal de classe - Semaine 4</span>
                    </button>
                    <button onclick="loadSampleHistory('sciences')" class="w-full flex items-center gap-2.5 px-3 py-2 text-left text-xs rounded-xl hover:bg-slate-800/70 text-slate-300 hover:text-white transition-colors">
                        <i data-lucide="message-square" class="w-3.5 h-3.5 text-slate-500 shrink-0"></i>
                        <span class="truncate">Examen Sciences 4e - Cellule</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Profil Enseignant en bas -->
        <div class="p-3 border-t border-slate-800 bg-navy-950/60">
            <div class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-800/50 transition-colors cursor-pointer" onclick="showToast('Profil Enseignant : Mode Démonstration Bêta activé')">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-indigo-600/30 border border-indigo-400/40 flex items-center justify-center text-indigo-200 font-semibold text-sm shrink-0">
                        JM
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-white truncate">Prof. Stuio IA</p>
                        <p class="text-[11px] text-emerald-400 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span>
                            Compte Enseignant
                        </p>
                    </div>
                </div>
                <i data-lucide="settings" class="w-4 h-4 text-slate-400 shrink-0"></i>
            </div>
        </div>
    </aside>

    <!-- ==================== ZONE CENTRALE PRINCIPALE ==================== -->
    <main class="flex-1 flex flex-col h-full min-w-0 bg-slate-50 relative">
        
        <!-- En-tête (Header) avec sélecteur de contexte pédagogique -->
        <header class="bg-white border-b border-slate-200/80 px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3 z-20 shadow-2xs">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors" aria-label="Menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="hidden sm:flex items-center gap-2 text-sm text-slate-500">
                    <span class="font-medium text-slate-800">Espace de préparation</span>
                    <span>/</span>
                    <span id="current-session-title" class="text-indigo-600 font-medium truncate max-w-[180px]">Nouvelle séance</span>
                </div>
            </div>

            <!-- Sélecteurs rapides de contexte pédagogique -->
            <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
                <!-- Niveau scolaire -->
                <div class="flex items-center gap-1.5 bg-slate-100/90 border border-slate-200/80 px-2.5 py-1.5 rounded-xl">
                    <i data-lucide="layers" class="w-3.5 h-3.5 text-indigo-600"></i>
                    <label for="level-select" class="sr-only">Niveau scolaire</label>
                    <select id="level-select" onchange="updateContextBadge()" class="bg-transparent text-xs sm:text-sm font-medium text-slate-700 focus:outline-none cursor-pointer">
                        <option value="Primaire">Primaire</option>
                        <option value="Secondaire / Humanités" selected>Secondaire / Humanités</option>
                        <option value="Supérieur / Université">Supérieur / Université</option>
                    </select>
                </div>

                <!-- Matière -->
                <div class="flex items-center gap-1.5 bg-slate-100/90 border border-slate-200/80 px-2.5 py-1.5 rounded-xl">
                    <i data-lucide="book" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <label for="subject-select" class="sr-only">Matière</label>
                    <select id="subject-select" onchange="updateContextBadge()" class="bg-transparent text-xs sm:text-sm font-medium text-slate-700 focus:outline-none cursor-pointer">
                        <option value="Mathématiques" selected>Mathématiques</option>
                        <option value="Français">Français</option>
                        <option value="Sciences / SVT">Sciences / SVT</option>
                        <option value="Histoire-Géographie">Histoire-Géographie</option>
                        <option value="Informatique / TIC">Informatique / TIC</option>
                        <option value="Physique-Chimie">Physique-Chimie</option>
                        <option value="Éducation Civique">Éducation Civique</option>
                    </select>
                </div>
            </div>
        </header>

        <!-- Zone de contenu défilante (Accueil OU Conversation) -->
        <div id="chat-scroll-container" class="flex-1 overflow-y-auto px-4 sm:px-6 py-6 scroll-smooth">
            <div class="max-w-4xl mx-auto">
                
                <!-- 1. ÉCRAN D'ACCUEIL (Visible quand la session est vide) -->
                <div id="welcome-screen" class="py-4 sm:py-10 animate-fade-in">
                    <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-medium mb-4">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Assistant IA Pédagogique • Version Bêta
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mb-3">
                            Bonjour Professeur, que préparons-nous aujourd'hui ?
                        </h1>
                        <p class="text-sm sm:text-base text-slate-500 leading-relaxed">
                            Générez en quelques secondes des fiches de préparation conformes aux approches par compétences, remplissez votre journal de classe ou concevez des évaluations avec barème.
                        </p>
                    </div>

                    <!-- 4 Cartes de démarrage rapide -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Carte 1 : Préparation de cours -->
                        <button onclick="quickStart('cours')" class="group text-left bg-white p-5 rounded-2xl border border-slate-200/90 hover:border-indigo-400 shadow-2xs hover:shadow-md transition-all flex items-start gap-4 cursor-pointer">
                            <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white flex items-center justify-center shrink-0 transition-colors">
                                <i data-lucide="book-open-check" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-900 group-hover:text-indigo-600 transition-colors text-sm sm:text-base">Préparation de cours</h3>
                                <p class="text-xs sm:text-sm text-slate-500 mt-1">Fiche complète avec objectifs opérationnels, DAS/APS, étapes didactiques et synthèse.</p>
                            </div>
                        </button>

                        <!-- Carte 2 : Journal de classe -->
                        <button onclick="quickStart('journal')" class="group text-left bg-white p-5 rounded-2xl border border-slate-200/90 hover:border-emerald-400 shadow-2xs hover:shadow-md transition-all flex items-start gap-4 cursor-pointer">
                            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center shrink-0 transition-colors">
                                <i data-lucide="notebook-pen" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-900 group-hover:text-emerald-600 transition-colors text-sm sm:text-base">Journal de classe</h3>
                                <p class="text-xs sm:text-sm text-slate-500 mt-1">Tableau structuré prêt à recopier : heure, branche, sujet de la leçon, tâche et observation.</p>
                            </div>
                        </button>

                        <!-- Carte 3 : Examen & Corrigé -->
                        <button onclick="quickStart('examen')" class="group text-left bg-white p-5 rounded-2xl border border-slate-200/90 hover:border-amber-400 shadow-2xs hover:shadow-md transition-all flex items-start gap-4 cursor-pointer">
                            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white flex items-center justify-center shrink-0 transition-colors">
                                <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-900 group-hover:text-amber-600 transition-colors text-sm sm:text-base">Examen & Corrigé</h3>
                                <p class="text-xs sm:text-sm text-slate-500 mt-1">Évaluation sommative ou interrogation avec questions graduées, barème sur 20 et corrigé type.</p>
                            </div>
                        </button>

                        <!-- Carte 4 : Exercices pratiques -->
                        <button onclick="quickStart('exercices')" class="group text-left bg-white p-5 rounded-2xl border border-slate-200/90 hover:border-sky-400 shadow-2xs hover:shadow-md transition-all flex items-start gap-4 cursor-pointer">
                            <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 group-hover:bg-sky-600 group-hover:text-white flex items-center justify-center shrink-0 transition-colors">
                                <i data-lucide="puzzle" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-900 group-hover:text-sky-600 transition-colors text-sm sm:text-base">Exercices & Remédiation</h3>
                                <p class="text-xs sm:text-sm text-slate-500 mt-1">Série d'applications progressives et situations d'intégration pour consolider les acquis.</p>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- 2. ZONE DE CONVERSATION / ESPACE DE TRAVAIL -->
                <div id="messages-container" class="space-y-6 hidden pb-4">
                    <!-- Les messages utilisateur et réponses structurées IA s'injectent ici -->
                </div>

            </div>
        </div>

        <!-- ==================== ZONE DE SAISIE EN BAS ==================== -->
        <div class="bg-white border-t border-slate-200/90 px-4 sm:px-6 py-3 sm:py-4 z-20">
            <div class="max-w-4xl mx-auto">
                
                <!-- Indicateur de pièce jointe simulée (caché par défaut) -->
                <div id="attachment-badge" class="hidden mb-2 inline-flex items-center gap-2 bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs font-medium px-3 py-1.5 rounded-xl">
                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                    <span id="attachment-name">Programme_National_Chapitre3.pdf</span>
                    <button onclick="removeAttachment()" class="hover:text-indigo-950 ml-1" title="Retirer">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>

                <!-- Conteneur principal de la saisie -->
                <div class="bg-slate-50 border border-slate-300/90 focus-within:border-indigo-500 focus-within:ring-4 focus-within:ring-indigo-500/10 rounded-2xl p-2 sm:p-2.5 transition-all shadow-2xs">
                    
                    <!-- Barre d'outils supérieure (Sélecteur de mode) -->
                    <div class="flex items-center justify-between gap-2 pb-2 mb-1.5 border-b border-slate-200/70 px-1 overflow-x-auto">
                        <div class="flex items-center gap-1.5 shrink-0">
                            <span class="text-[11px] font-medium text-slate-400 mr-1 hidden sm:inline">Mode :</span>
                            <button type="button" onclick="setMode('libre')" data-mode="libre" class="mode-btn active-mode px-2.5 py-1 rounded-lg text-xs font-medium transition-colors bg-indigo-600 text-white">
                                Chat libre
                            </button>
                            <button type="button" onclick="setMode('cours')" data-mode="cours" class="mode-btn px-2.5 py-1 rounded-lg text-xs font-medium transition-colors text-slate-600 hover:bg-slate-200/70">
                                Fiche de cours
                            </button>
                            <button type="button" onclick="setMode('journal')" data-mode="journal" class="mode-btn px-2.5 py-1 rounded-lg text-xs font-medium transition-colors text-slate-600 hover:bg-slate-200/70">
                                Journal
                            </button>
                            <button type="button" onclick="setMode('examen')" data-mode="examen" class="mode-btn px-2.5 py-1 rounded-lg text-xs font-medium transition-colors text-slate-600 hover:bg-slate-200/70">
                                Examen
                            </button>
                        </div>

                        <span id="context-pill" class="text-[11px] font-medium text-slate-500 bg-white border border-slate-200 px-2 py-0.5 rounded-md shrink-0 hidden md:inline-block">
                            Secondaire / Humanités • Mathématiques
                        </span>
                    </div>

                    <!-- Zone Textarea + Boutons -->
                    <div class="flex items-end gap-2">
                        <!-- Bouton pièce jointe simulé -->
                        <button type="button" onclick="simulateAttachment()" title="Joindre un support de cours ou programme (PDF, Word)" class="p-2.5 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-colors shrink-0 cursor-pointer">
                            <i data-lucide="paperclip" class="w-5 h-5"></i>
                        </button>

                        <!-- Textarea extensible -->
                        <textarea 
                            id="prompt-input" 
                            rows="1" 
                            placeholder="Posez une question pédagogique ou décrivez la leçon à préparer..." 
                            class="w-full bg-transparent text-sm sm:text-base text-slate-800 placeholder-slate-400 focus:outline-none resize-none py-2 max-h-36 leading-relaxed"
                            oninput="autoResizeTextarea(this)"
                            onkeydown="handleKeyDown(event)"
                        ></textarea>

                        <!-- Bouton d'envoi -->
                        <button type="button" id="send-btn" onclick="handleSend()" class="p-2.5 bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 text-white rounded-xl transition-all shadow-sm shrink-0 flex items-center justify-center cursor-pointer" title="Envoyer">
                            <i data-lucide="send-horizontal" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <p class="text-[11px] text-center text-slate-400 mt-2">
                    ProfAI Studio (Version Bêta) • Les contenus générés sont des propositions pédagogiques à adapter à votre classe.
                </p>
            </div>
        </div>
    </main>

    <!-- Notification Toast discrète -->
    <div id="toast" class="fixed bottom-24 right-6 bg-navy-900 text-white text-xs sm:text-sm font-medium px-4 py-2.5 rounded-xl shadow-lg border border-slate-700 flex items-center gap-2 opacity-0 pointer-events-none transition-all duration-300 z-50">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i>
        <span id="toast-message">Action effectuée</span>
    </div>

    <!-- Zone cachée dédiée à l'impression propre -->
    <div id="printable-area" class="hidden"></div>

    <!-- ==================== LOGIQUE JAVASCRIPT ==================== -->
    <script>
        // Fonction sécurisée pour initialiser les icônes Lucide sans bloquer l'application
        function renderIcons() {
            if (window.lucide && typeof window.lucide.createIcons === 'function') {
                window.lucide.createIcons();
            }
        }

        // Initialisation au chargement du DOM et de la fenêtre
        document.addEventListener('DOMContentLoaded', renderIcons);
        window.addEventListener('load', renderIcons);
        renderIcons();

        // État global de l'application
        let currentMode = 'libre';
        let lastUserPrompt = '';
        let messageCounter = 0;

        // Gestion de la barre latérale mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobile-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        // Auto-redimensionnement du textarea
        function autoResizeTextarea(el) {
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 144) + 'px';
        }

        // Envoi avec Entrée (Shift+Entrée pour nouvelle ligne)
        function handleKeyDown(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                handleSend();
            }
        }

        // Mise à jour du badge de contexte (Niveau + Matière)
        function updateContextBadge() {
            const level = document.getElementById('level-select').value;
            const subject = document.getElementById('subject-select').value;
            document.getElementById('context-pill').textContent = `${level} • ${subject}`;
        }

        // Changement de mode dans la barre de saisie
        function setMode(mode) {
            currentMode = mode;
            const buttons = document.querySelectorAll('.mode-btn');
            buttons.forEach(btn => {
                if (btn.dataset.mode === mode) {
                    btn.classList.add('bg-indigo-600', 'text-white');
                    btn.classList.remove('text-slate-600', 'hover:bg-slate-200/70');
                } else {
                    btn.classList.remove('bg-indigo-600', 'text-white');
                    btn.classList.add('text-slate-600', 'hover:bg-slate-200/70');
                }
            });

            const input = document.getElementById('prompt-input');
            const placeholders = {
                'libre': "Posez une question pédagogique ou décrivez la leçon à préparer...",
                'cours': "Ex: Prépare une fiche de cours sur les équations du premier degré...",
                'journal': "Ex: Rédige le journal de classe pour la semaine sur la photosynthèse...",
                'examen': "Ex: Crée une interrogation sur 20 points avec corrigé sur la Révolution industrielle..."
            };
            input.placeholder = placeholders[mode] || placeholders['libre'];
        }

        // Simulation de pièce jointe
        function simulateAttachment() {
            const files = [
                "Programme_National_Officiel.pdf",
                "Support_Cours_Chapitre2.docx",
                "Grille_Evaluation_Competences.pdf"
            ];
            const randomFile = files[Math.floor(Math.random() * files.length)];
            document.getElementById('attachment-name').textContent = randomFile;
            document.getElementById('attachment-badge').classList.remove('hidden');
            showToast("Document pédagogique joint au contexte");
        }

        function removeAttachment() {
            document.getElementById('attachment-badge').classList.add('hidden');
        }

        // Nouvelle session (réinitialise l'écran d'accueil)
        function startNewSession() {
            document.getElementById('messages-container').innerHTML = '';
            document.getElementById('messages-container').classList.add('hidden');
            document.getElementById('welcome-screen').classList.remove('hidden');
            document.getElementById('current-session-title').textContent = 'Nouvelle séance';
            document.getElementById('prompt-input').value = '';
            removeAttachment();
            setMode('libre');
            if (window.innerWidth < 1024) {
                const sidebar = document.getElementById('sidebar');
                if (!sidebar.classList.contains('-translate-x-full')) toggleSidebar();
            }
        }

        // Raccourcis de la barre latérale (Templates)
        function triggerTemplate(type) {
            if (window.innerWidth < 1024) toggleSidebar();
            quickStart(type);
        }

        // Cartes de démarrage rapide
        function quickStart(type) {
            const subject = document.getElementById('subject-select').value;
            const level = document.getElementById('level-select').value;

            const presets = {
                'cours': {
                    mode: 'cours',
                    text: `Prépare une fiche de préparation de cours complète en ${subject} (${level}) sur un thème fondamental du programme, incluant les objectifs opérationnels, le DAS/APS et le déroulement méthodologique.`
                },
                'journal': {
                    mode: 'journal',
                    text: `Génère un modèle de Journal de classe structuré pour cette semaine en ${subject} (${level}) avec les rubriques officielles (Heure, Branche, Sujet de la leçon, Tâche/Devoir, Observation).`
                },
                'examen': {
                    mode: 'examen',
                    text: `Crée un sujet d'examen / interrogation noté sur 20 points en ${subject} (${level}) avec des questions progressives, un barème détaillé et le corrigé type.`
                },
                'synthese': {
                    mode: 'libre',
                    text: `Propose une fiche de synthèse claire et vulgarisée pour aider mes élèves de ${level} à retenir l'essentiel d'un chapitre complexe en ${subject}.`
                },
                'exercices': {
                    mode: 'libre',
                    text: `Conçois une série de 4 exercices progressifs (du niveau basique à la situation d'intégration) en ${subject} pour le niveau ${level}, accompagnés de leurs solutions.`
                }
            };

            const selected = presets[type] || presets['cours'];
            setMode(selected.mode);
            const input = document.getElementById('prompt-input');
            input.value = selected.text;
            autoResizeTextarea(input);
            handleSend();
        }

        // Chargement d'un élément de l'historique récent pour la démo
        function loadSampleHistory(key) {
            if (window.innerWidth < 1024) toggleSidebar();
            const samples = {
                'math': {
                    level: 'Secondaire / Humanités',
                    subject: 'Mathématiques',
                    mode: 'cours',
                    prompt: "Prépare une fiche de cours complète sur la résolution des équations du premier degré à une inconnue."
                },
                'journal': {
                    level: 'Primaire',
                    subject: 'Français',
                    mode: 'journal',
                    prompt: "Génère mon journal de classe de la semaine 4 sur l'accord du participe passé avec l'auxiliaire être."
                },
                'sciences': {
                    level: 'Secondaire / Humanités',
                    subject: 'Sciences / SVT',
                    mode: 'examen',
                    prompt: "Crée un examen de Sciences sur 20 points portant sur la structure de la cellule animale et végétale."
                }
            };

            const item = samples[key];
            if (!item) return;

            document.getElementById('level-select').value = item.level;
            document.getElementById('subject-select').value = item.subject;
            updateContextBadge();
            setMode(item.mode);

            document.getElementById('messages-container').innerHTML = '';
            const input = document.getElementById('prompt-input');
            input.value = item.prompt;
            handleSend();
        }

        // Gestion de l'envoi d'un message
        function handleSend() {
            const input = document.getElementById('prompt-input');
            const text = input.value.trim();
            if (!text) return;

            lastUserPrompt = text;
            const level = document.getElementById('level-select').value;
            const subject = document.getElementById('subject-select').value;
            const hasAttachment = !document.getElementById('attachment-badge').classList.contains('hidden');
            const attachmentName = document.getElementById('attachment-name').textContent;

            // Basculer de l'accueil vers la vue conversation
            document.getElementById('welcome-screen').classList.add('hidden');
            const msgContainer = document.getElementById('messages-container');
            msgContainer.classList.remove('hidden');

            // Mettre à jour le titre de la session dans le header
            document.getElementById('current-session-title').textContent = `${subject} — ${text.substring(0, 28)}...`;

            // Ajouter le message de l'enseignant
            appendUserMessage(text, level, subject, hasAttachment ? attachmentName : null);

            // Réinitialiser le champ de saisie
            input.value = '';
            input.style.height = 'auto';
            removeAttachment();

            // Afficher l'indicateur de génération IA
            const typingId = appendTypingIndicator();
            scrollToBottom();

            // Simuler un temps de réflexion réaliste puis afficher la réponse structurée
            setTimeout(() => {
                removeTypingIndicator(typingId);
                const aiHtml = generatePedagogicalResponse(text, currentMode, level, subject);
                appendAIMessage(aiHtml);
                scrollToBottom();
            }, 950);
        }

        // Affichage du message utilisateur
        function appendUserMessage(text, level, subject, attachment) {
            const container = document.getElementById('messages-container');
            const div = document.createElement('div');
            div.className = 'flex justify-end animate-fade-in';
            
            const attachmentHtml = attachment ? `
                <div class="mb-2 inline-flex items-center gap-1.5 bg-indigo-700/60 text-indigo-100 text-xs px-2.5 py-1 rounded-lg border border-indigo-400/30">
                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                    <span>${escapeHtml(attachment)}</span>
                </div>
            ` : '';

            div.innerHTML = `
                <div class="max-w-2xl bg-indigo-600 text-white rounded-2xl rounded-tr-sm px-4 sm:px-5 py-3.5 shadow-sm">
                    <div class="flex items-center gap-2 text-[11px] text-indigo-200 mb-1 font-medium">
                        <span>${escapeHtml(level)}</span>
                        <span>•</span>
                        <span>${escapeHtml(subject)}</span>
                    </div>
                    ${attachmentHtml}
                    <p class="text-sm sm:text-base leading-relaxed whitespace-pre-wrap">${escapeHtml(text)}</p>
                </div>
            `;
            container.appendChild(div);
            renderIcons();
        }

        // Indicateur de chargement IA
        function appendTypingIndicator() {
            const id = 'typing-' + Date.now();
            const container = document.getElementById('messages-container');
            const div = document.createElement('div');
            div.id = id;
            div.className = 'flex items-start gap-3 animate-fade-in';
            div.innerHTML = `
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-emerald-500 flex items-center justify-center text-white shrink-0 shadow-sm">
                    <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl rounded-tl-sm px-4 py-3.5 shadow-2xs flex items-center gap-2">
                    <span class="text-xs font-medium text-slate-500 mr-1">Structuration pédagogique en cours</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 typing-dot"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 typing-dot"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 typing-dot"></span>
                </div>
            `;
            container.appendChild(div);
            renderIcons();
            return id;
        }

        function removeTypingIndicator(id) {
            const el = document.getElementById(id);
            if (el) el.remove();
        }

        // Affichage de la réponse structurée de l'IA avec boutons d'action
        function appendAIMessage(contentHtml) {
            messageCounter++;
            const msgId = `ai-response-${messageCounter}`;
            const container = document.getElementById('messages-container');
            const div = document.createElement('div');
            div.className = 'flex items-start gap-3 sm:gap-4 animate-fade-in';

            div.innerHTML = `
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-emerald-500 flex items-center justify-center text-white shrink-0 shadow-sm mt-1">
                    <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                </div>
                <div class="flex-1 min-w-0 bg-white border border-slate-200/90 rounded-2xl rounded-tl-sm shadow-xs overflow-hidden">
                    <!-- Contenu pédagogique généré -->
                    <div id="${msgId}" class="p-5 sm:p-6 text-slate-800 text-sm sm:text-[15px] leading-relaxed space-y-4">
                        ${contentHtml}
                    </div>

                    <!-- Barre d'actions en bas de la réponse -->
                    <div class="bg-slate-50/90 border-t border-slate-100 px-4 sm:px-6 py-2.5 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <button onclick="copyResponse('${msgId}')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-indigo-600 hover:bg-white border border-transparent hover:border-slate-200 transition-all cursor-pointer">
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                                <span>Copier</span>
                            </button>
                            <button onclick="printResponse('${msgId}')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-emerald-600 hover:bg-white border border-transparent hover:border-slate-200 transition-all cursor-pointer">
                                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                <span>Exporter PDF / Imprimer</span>
                            </button>
                            <button onclick="regenerateResponse()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-amber-600 hover:bg-white border border-transparent hover:border-slate-200 transition-all cursor-pointer">
                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                                <span>Régénérer</span>
                            </button>
                        </div>
                        <span class="text-[11px] text-slate-400">Généré par ProfAI Bêta</span>
                    </div>
                </div>
            `;
            container.appendChild(div);
            renderIcons();
        }

        // ==================== MOTEUR DE GÉNÉRATION PÉDAGOGIQUE INTELLIGENT ====================
        function generatePedagogicalResponse(prompt, mode, level, subject) {
            const pLower = prompt.toLowerCase();
            
            // Détection intelligente de l'intention (selon le mode ou les mots-clés du prompt)
            let detectedType = mode;
            if (mode === 'libre') {
                if (pLower.includes('journal') || pLower.includes('semaine') || pLower.includes('cahier')) {
                    detectedType = 'journal';
                } else if (pLower.includes('examen') || pLower.includes('interro') || pLower.includes('barème') || pLower.includes('évaluation') || pLower.includes('corrigé')) {
                    detectedType = 'examen';
                } else if (pLower.includes('fiche') || pLower.includes('cours') || pLower.includes('leçon') || pLower.includes('aps') || pLower.includes('das')) {
                    detectedType = 'cours';
                }
            }

            // Extraction d'un sujet propre à afficher dans les en-têtes de documents
            const topicTitle = extractTopic(prompt, subject);

            // 1. TEMPLATE : FICHE DE PRÉPARATION DE COURS (APS / DAS)
            if (detectedType === 'cours') {
                return `
                    <div class="border-b border-slate-200 pb-4 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-xs font-semibold uppercase tracking-wide mb-1">Fiche de Préparation Pédagogique</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">${escapeHtml(topicTitle)}</h2>
                        </div>
                        <div class="text-xs text-slate-500 bg-slate-100 px-3 py-2 rounded-xl">
                            <div><strong>Discipline :</strong> ${escapeHtml(subject)}</div>
                            <div><strong>Niveau :</strong> ${escapeHtml(level)} • <strong>Durée :</strong> 50 min</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200/80 text-xs sm:text-sm">
                        <div>
                            <p class="font-semibold text-indigo-900 mb-1">Domaine d'Apprentissage (DAS) :</p>
                            <p class="text-slate-600">Maîtrise des concepts fondamentaux et résolution de situations problèmes liées à <em>${escapeHtml(subject)}</em>.</p>
                        </div>
                        <div>
                            <p class="font-semibold text-emerald-900 mb-1">Compétence de base / APS :</p>
                            <p class="text-slate-600">Traiter avec succès des situations faisant appel à l'analyse, la modélisation et l'argumentation structurée.</p>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-900 text-sm uppercase tracking-wider mb-2 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                            Objectifs Opérationnels
                        </h3>
                        <p class="text-slate-600 mb-2">À l'issue de la leçon, l'élève sera capable de :</p>
                        <ul class="list-disc pl-5 space-y-1 text-slate-700">
                            <li><strong>Identifier</strong> et définir avec précision les notions clés liées au thème étudié.</li>
                            <li><strong>Appliquer</strong> la démarche méthodologique appropriée sur un cas concret.</li>
                            <li><strong>Résoudre</strong> de manière autonome une situation d'intégration similaire en fin de séance.</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-900 text-sm uppercase tracking-wider mb-2 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Déroulement Méthodologique de la Leçon
                        </h3>
                        <div class="overflow-x-auto border border-slate-200 rounded-xl">
                            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                                <thead>
                                    <tr class="bg-slate-100 text-slate-700 border-b border-slate-200">
                                        <th class="p-3 font-semibold w-28">Étapes / Durée</th>
                                        <th class="p-3 font-semibold">Activités de l'Enseignant</th>
                                        <th class="p-3 font-semibold">Activités des Élèves</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    <tr>
                                        <td class="p-3 font-medium text-indigo-700 align-top">1. Mise en train<br><span class="text-xs text-slate-400">(10 min)</span></td>
                                        <td class="p-3 align-top">Rappel des prérequis par questions ciblées. Présentation d'une situation de départ concrète motivante.</td>
                                        <td class="p-3 align-top">Répondent aux questions, observent la situation et formulent leurs premières hypothèses.</td>
                                    </tr>
                                    <tr>
                                        <td class="p-3 font-medium text-indigo-700 align-top">2. Exploitation & Analyse<br><span class="text-xs text-slate-400">(25 min)</span></td>
                                        <td class="p-3 align-top">Guide la découverte des règles essentielles, structure les étapes au tableau et valide les démonstrations.</td>
                                        <td class="p-3 align-top">Analysent en sous-groupes, dégagent les propriétés et participent à la construction de la synthèse.</td>
                                    </tr>
                                    <tr>
                                        <td class="p-3 font-medium text-indigo-700 align-top">3. Synthèse & Évaluation<br><span class="text-xs text-slate-400">(15 min)</span></td>
                                        <td class="p-3 align-top">Dicte le résumé essentiel et propose un exercice d'application immédiate pour vérifier l'atteinte des objectifs.</td>
                                        <td class="p-3 align-top">Copient la synthèse dans le cahier et résolvent individuellement l'application proposée.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            }

            // 2. TEMPLATE : JOURNAL DE CLASSE
            if (detectedType === 'journal') {
                return `
                    <div class="border-b border-slate-200 pb-4 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-xs font-semibold uppercase tracking-wide mb-1">Document Administratif & Pédagogique</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Journal de Classe — ${escapeHtml(subject)}</h2>
                        </div>
                        <div class="text-xs text-slate-500 bg-slate-100 px-3 py-2 rounded-xl">
                            <div><strong>Classe :</strong> ${escapeHtml(level)}</div>
                            <div><strong>Période :</strong> Semaine en cours</div>
                        </div>
                    </div>

                    <p class="text-slate-600 text-sm">Voici la proposition structurée prête à être reportée dans votre cahier journal :</p>

                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <thead>
                                <tr class="bg-navy-900 text-white">
                                    <th class="p-3 font-semibold">Date & Heure</th>
                                    <th class="p-3 font-semibold">Branche / Sous-branche</th>
                                    <th class="p-3 font-semibold">Sujet de la leçon (Contenu)</th>
                                    <th class="p-3 font-semibold">Tâche / Devoir</th>
                                    <th class="p-3 font-semibold">Observation</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                <tr class="hover:bg-slate-50">
                                    <td class="p-3 font-medium whitespace-nowrap align-top">Lundi<br><span class="text-xs text-slate-500">08h00 - 08h50</span></td>
                                    <td class="p-3 align-top font-medium text-indigo-700">${escapeHtml(subject)}</td>
                                    <td class="p-3 align-top"><strong>Introduction :</strong> ${escapeHtml(topicTitle)}. Analyse des prérequis et mise en situation.</td>
                                    <td class="p-3 align-top text-slate-600">Relire la fiche n°1 et préparer 2 exemples.</td>
                                    <td class="p-3 align-top text-emerald-600 font-medium">Leçon vue</td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="p-3 font-medium whitespace-nowrap align-top">Mercredi<br><span class="text-xs text-slate-500">10h15 - 11h05</span></td>
                                    <td class="p-3 align-top font-medium text-indigo-700">${escapeHtml(subject)}</td>
                                    <td class="p-3 align-top"><strong>Approfondissement :</strong> Démonstration des règles et exercices dirigés au tableau.</td>
                                    <td class="p-3 align-top text-slate-600">Exercices d'application n°1 à 4 (p. 42).</td>
                                    <td class="p-3 align-top text-emerald-600 font-medium">Bonne participation</td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="p-3 font-medium whitespace-nowrap align-top">Vendredi<br><span class="text-xs text-slate-500">11h10 - 12h00</span></td>
                                    <td class="p-3 align-top font-medium text-indigo-700">${escapeHtml(subject)}</td>
                                    <td class="p-3 align-top"><strong>Évaluation formative :</strong> Correction du devoir et mini-interrogation de contrôle.</td>
                                    <td class="p-3 align-top text-slate-600">Révision générale pour la semaine prochaine.</td>
                                    <td class="p-3 align-top text-slate-500">À dispenser</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                `;
            }

            // 3. TEMPLATE : EXAMEN / INTERROGATION AVEC BARÈME
            if (detectedType === 'examen') {
                return `
                    <div class="border-b border-slate-200 pb-4 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-md bg-amber-50 text-amber-700 text-xs font-semibold uppercase tracking-wide mb-1">Évaluation Sommative • Barème sur 20</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Épreuve de ${escapeHtml(subject)}</h2>
                        </div>
                        <div class="text-xs text-slate-600 bg-slate-100 px-3 py-2 rounded-xl border border-slate-200">
                            <div><strong>Niveau :</strong> ${escapeHtml(level)}</div>
                            <div><strong>Durée :</strong> 1h00 • <strong>Note :</strong> ___ / 20</div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="p-4 rounded-xl border border-slate-200 bg-white">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="font-bold text-slate-900">Partie I : Restitution et compréhension des savoirs</h3>
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">6 points</span>
                            </div>
                            <ol class="list-decimal pl-5 space-y-2 text-slate-700">
                                <li>Définissez clairement les deux concepts fondamentaux abordés dans le chapitre sur <em>${escapeHtml(topicTitle)}</em>. <span class="text-xs font-semibold text-indigo-600">(3 pts)</span></li>
                                <li>Répondez par <strong>Vrai</strong> ou <strong>Faux</strong> et justifiez brièvement votre réponse : <span class="text-xs font-semibold text-indigo-600">(3 pts)</span>
                                    <ul class="list-disc pl-5 mt-1 text-slate-600 text-xs sm:text-sm">
                                        <li>a) L'application directe de la règle principale s'effectue toujours sans condition préalable.</li>
                                        <li>b) L'analyse des données initiales permet de vérifier la cohérence du résultat final.</li>
                                    </ul>
                                </li>
                            </ol>
                        </div>

                        <div class="p-4 rounded-xl border border-slate-200 bg-white">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="font-bold text-slate-900">Partie II : Application méthodologique</h3>
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">8 points</span>
                            </div>
                            <p class="text-slate-700 mb-2">En vous appuyant sur les propriétés étudiées en classe :</p>
                            <ol class="list-decimal pl-5 space-y-1.5 text-slate-700">
                                <li>Identifiez les paramètres essentiels de l'énoncé proposé au tableau. <span class="text-xs font-semibold text-indigo-600">(3 pts)</span></li>
                                <li>Développez étape par étape la résolution complète en justifiant chaque passage. <span class="text-xs font-semibold text-indigo-600">(5 pts)</span></li>
                            </ol>
                        </div>

                        <div class="p-4 rounded-xl border border-slate-200 bg-white">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="font-bold text-slate-900">Partie III : Situation d'intégration (Compétence)</h3>
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">6 points</span>
                            </div>
                            <p class="text-slate-700">Un établissement scolaire souhaite optimiser l'organisation de ses ressources pédagogiques en s'appuyant sur les notions de <em>${escapeHtml(topicTitle)}</em>. Rédigez une argumentation structurée proposant une solution concrète et vérifiable.</p>
                        </div>

                        <!-- Corrigé type encadré -->
                        <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200">
                            <h4 class="font-bold text-emerald-900 text-xs uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                                Grille de correction & Critères d'évaluation
                            </h4>
                            <p class="text-xs sm:text-sm text-emerald-800">
                                <strong>Pertinence (2 pts) :</strong> Adéquation de la démarche avec la consigne. • 
                                <strong>Utilisation correcte des outils (2 pts) :</strong> Exactitude des formules/concepts. • 
                                <strong>Cohérence & Présentation (2 pts) :</strong> Clarté de la rédaction et soin de la copie.
                            </p>
                        </div>
                    </div>
                `;
            }

            // 4. TEMPLATE PAR DÉFAUT : RÉPONSE PÉDAGOGIQUE GÉNÉRALE / SYNTHÈSE / EXERCICES
            return `
                <div class="border-b border-slate-200 pb-3">
                    <span class="inline-block px-2.5 py-0.5 rounded-md bg-sky-50 text-sky-700 text-xs font-semibold uppercase tracking-wide mb-1">Accompagnement Pédagogique • ${escapeHtml(subject)}</span>
                    <h2 class="text-lg font-bold text-slate-900">Proposition pédagogique pour le niveau ${escapeHtml(level)}</h2>
                </div>

                <p class="text-slate-700">Voici une structuration claire et directement exploitable en classe pour répondre à votre demande :</p>

                <div class="bg-slate-50 border border-slate-200/90 rounded-xl p-4 space-y-3">
                    <h3 class="font-bold text-slate-900 text-sm">1. Points clés à transmettre aux élèves</h3>
                    <ul class="list-disc pl-5 space-y-1.5 text-slate-700 text-sm">
                        <li><strong>Concept central :</strong> Comprendre le mécanisme fondamental avant de mémoriser les cas particuliers.</li>
                        <li><strong>Méthode de résolution :</strong> Toujours analyser l'énoncé, identifier les données connues, appliquer la règle et vérifier la vraisemblance du résultat.</li>
                        <li><strong>Piège fréquent à éviter :</strong> Attirer l'attention des élèves sur la confusion habituelle entre l'étape d'observation et la conclusion.</li>
                    </ul>
                </div>

                <div class="bg-indigo-50/50 border border-indigo-100 rounded-xl p-4 space-y-2">
                    <h3 class="font-bold text-indigo-950 text-sm">2. Activité d'application rapide en classe (15 min)</h3>
                    <p class="text-sm text-slate-700"><strong>Consigne élève :</strong> « En binôme, analysez la situation proposée, dégagez les trois étapes essentielles de résolution et préparez une restitution orale de 2 minutes devant la classe. »</p>
                </div>

                <p class="text-xs text-slate-500 italic">Astuce : Vous pouvez utiliser les modes <strong>"Fiche de cours"</strong>, <strong>"Journal"</strong> ou <strong>"Examen"</strong> ci-dessous pour transformer ce contenu en document officiel prêt à imprimer.</p>
            `;
        }

        // Extraction intelligente d'un titre à partir de la requête de l'utilisateur
        function extractTopic(prompt, fallbackSubject) {
            const clean = prompt.replace(/prépare|génère|crée|rédige|une fiche de cours|un journal de classe|un examen|sur|en|pour/gi, '').trim();
            if (clean.length > 6 && clean.length < 75) {
                return clean.charAt(0).toUpperCase() + clean.slice(1);
            }
            return `Séquence pédagogique : ${fallbackSubject}`;
        }

        // Actions sur les réponses générées (Copier, Imprimer/PDF, Régénérer)
        function copyResponse(elementId) {
            const el = document.getElementById(elementId);
            if (!el) return;
            const textToCopy = el.innerText;

            const tempTextarea = document.createElement('textarea');
            tempTextarea.value = textToCopy;
            document.body.appendChild(tempTextarea);
            tempTextarea.select();
            try {
                document.execCommand('copy');
                showToast("Contenu pédagogique copié dans le presse-papiers !");
            } catch (err) {
                showToast("Impossible de copier automatiquement.");
            }
            document.body.removeChild(tempTextarea);
        }

        function printResponse(elementId) {
            const el = document.getElementById(elementId);
            if (!el) return;
            const printArea = document.getElementById('printable-area');
            printArea.innerHTML = `
                <div style="font-family: 'Inter', sans-serif; max-width: 800px; margin: 0 auto;">
                    <div style="border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                        <strong>ProfAI Studio — Fiche Pédagogique</strong>
                        <span style="font-size: 12px; color: #64748b;">Généré le ${new Date().toLocaleDateString('fr-FR')}</span>
                    </div>
                    ${el.innerHTML}
                </div>
            `;
            window.print();
        }

        function regenerateResponse() {
            if (!lastUserPrompt) return;
            const typingId = appendTypingIndicator();
            scrollToBottom();
            setTimeout(() => {
                removeTypingIndicator(typingId);
                const level = document.getElementById('level-select').value;
                const subject = document.getElementById('subject-select').value;
                const aiHtml = generatePedagogicalResponse(lastUserPrompt, currentMode, level, subject);
                appendAIMessage(aiHtml);
                scrollToBottom();
                showToast("Nouvelle variante pédagogique générée");
            }, 850);
        }

        // Utilitaires UI
        function scrollToBottom() {
            const container = document.getElementById('chat-scroll-container');
            container.scrollTo({ top: container.scrollHeight, behavior: 'smooth' });
        }

        function showToast(message) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-message').textContent = message;
            toast.classList.remove('opacity-0', 'pointer-events-none');
            setTimeout(() => {
                toast.classList.add('opacity-0', 'pointer-events-none');
            }, 3000);
        }

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }
    </script>
</body>
</html>