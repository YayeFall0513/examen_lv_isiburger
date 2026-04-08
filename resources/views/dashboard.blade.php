<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de Bord - Statistiques ISI BURGER') }}
        </h2>
    </x-slot>
@foreach(auth()->user()->unreadNotifications as $notification)
    <div id="notif-{{ $notification->id }}" class="notification-toast p-4 mb-3 bg-blue-100 border-l-4 border-blue-600 text-blue-900 shadow-lg flex justify-between items-center transition-opacity duration-500">
        <a href="{{ route('notifications.read_and_redirect', $notification->id) }}" class="flex-grow">
            <span class="font-bold">🔔 {{ $notification->data['message'] }}</span>
            <p class="text-xs">Cliquer pour gérer la commande</p>
        </a>
        <button onclick="document.getElementById('notif-{{ $notification->id }}').remove()" class="text-blue-400 hover:text-blue-900">
            ✕
        </button>
    </div>
@endforeach
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
                    <div class="p-6 text-gray-900">
                        <div class="text-sm font-medium text-gray-500 uppercase">Commandes en cours</div>
                        <div class="mt-1 text-3xl font-bold text-blue-600">{{ $commandesEnCours }}</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500">
                    <div class="p-6 text-gray-900">
                        <div class="text-sm font-medium text-gray-500 uppercase">Validées </div>
                        <div class="mt-1 text-3xl font-bold text-green-600">{{ $commandesValidees }}</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-orange-500">
                    <div class="p-6 text-gray-900">
                        <div class="text-sm font-medium text-gray-500 uppercase">Recette du jour</div>
                        <div class="mt-1 text-3xl font-bold text-orange-600">{{ number_format($recetteJour, 0, ',', ' ') }} FCFA</div>
                    </div>
                </div>
            </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold mb-4 text-gray-700">Nombre de commandes par mois</h3>
        <div style="height: 250px;">
            <canvas id="ordersChart"></canvas>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold mb-4 text-gray-700">Produits par catégorie (Top Ventes)</h3>
        <div style="height: 250px;">
            <canvas id="categoriesChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- GRAPHIQUE 1 : COMMANDES PAR MOIS (Données Réelles) ---
        const realOrdersData = @json($chartOrdersData); // Récupère le tableau des 12 mois
        
        const ctxOrders = document.getElementById('ordersChart').getContext('2d');
        new Chart(ctxOrders, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sept', 'Oct', 'Nov', 'Déc'],
                datasets: [{
                    label: 'Nombre de commandes',
                    data: realOrdersData, 
                    backgroundColor: '#3b82f6',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        // --- GRAPHIQUE 2 : TOP BURGERS (Données Réelles) ---
        // On extrait les noms (labels) et les quantités (values) depuis la variable PHP
        const catLabels = @json(collect($categoriesData)->pluck('label'));
        const catValues = @json(collect($categoriesData)->pluck('value'));

        const ctxCats = document.getElementById('categoriesChart').getContext('2d');
        new Chart(ctxCats, {
            type: 'doughnut',
            data: {
                labels: catLabels,
                datasets: [{
                    data: catValues,
                    backgroundColor: ['#f59e0b', '#10b981', '#3b82f6', '#ef4444', '#8b5cf6'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // On récupère toutes les notifications
        const notifications = document.querySelectorAll('.notification-toast');

        notifications.forEach(function(notif) {
            // On attend 5000 millisecondes (5 secondes)
            setTimeout(function() {
                // On ajoute un effet de fondu (si tu utilises Tailwind)
                notif.style.opacity = '0';
                
                // On supprime l'élément du HTML après l'animation (500ms après)
                setTimeout(() => notif.remove(), 500);
            }, 5000);
        });
    });
</script>
</x-app-layout>