@extends('layouts.app')

@section('content')
<<<<<<< HEAD
<div class="max-w-4xl mx-auto px-4 py-10">

    <!-- Étapes du panier -->
    <div class="flex flex-col sm:flex-row items-center justify-center mb-8 sm:space-x-4 space-y-4 sm:space-y-0">
        <!-- Panier -->
        <div class="flex items-center space-x-2 text-blue-600">
            <div class="w-9 h-9 rounded-full bg-blue-900 text-white flex items-center justify-center font-bold">1</div>
            <span class="font-medium">Panier</span>
        </div>
        <div class="hidden sm:block w-8 h-1 bg-blue-300"></div>

        <!-- Informations -->
        <div class="flex items-center space-x-2 text-blue-600">
            <div class="w-9 h-9 rounded-full bg-blue-900 text-white flex items-center justify-center font-bold">2</div>
            <span class="font-medium">Informations</span>
        </div>
        <div class="hidden sm:block w-8 h-1 bg-blue-300"></div>

        <!-- Terminé -->
        <div class="flex items-center space-x-2 text-gray-400">
            <div class="w-9 h-9 rounded-full bg-gray-300 text-white flex items-center justify-center font-bold">3</div>
            <span class="font-medium">Commande terminée</span>
        </div>
    </div>

    <!-- Grille : résumé à gauche / formulaire à droite -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- Résumé de la commande -->
        <div class="bg-gray-100 p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">🧾 Résumé de la commande</h2>
            @if($selectedProducts->isEmpty())
                <p>Aucun produit sélectionné.</p>
            @else
                <ul>
                  @foreach($selectedProducts as $product)
                        <li class="flex justify-between mb-4 border-b pb-2">
                            <div>
                                <p class="font-medium"> {{ $product->name }} </p>
                                <p class="text-sm text-gray-500">Qté :  {{ $product->quantity }}</p>
                                <p class="text-sm text-gray-500">Couleur: {{ $product->attributes->color ?? 'N/A' }}, Taille: {{ $product->attributes->size ?? 'N/A' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-700">{{ $product->price * $product->quantity }} Dhs</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="font-bold mt-4 text-lg">
                    Total global : {{ $total }} Dhs
=======

<div class="bg-yellow-700 h-16"></div>
<div class="max-w-3xl mx-auto px-4 py-12">

    <!-- Carte Checkout -->
    <div class="bg-white rounded-2xl shadow-lg border border-yellow-100 p-8">
        <h1 class="text-3xl font-bold text-center text-yellow-600 mb-6">
            🧁 Finaliser votre commande
        </h1>


        <!-- Résumé commande -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 mb-8">
            <h2 class="text-xl font-semibold text-yellow-700 mb-4">Votre panier</h2>

            @if($selectedProducts->isEmpty())
                <p class="text-gray-500 text-center">Aucun produit sélectionné.</p>
            @else
                <ul class="divide-y divide-yellow-100">
                    @foreach($selectedProducts as $product)
                        <li class="flex justify-between py-3">
                            <div>
                                <p class="font-medium text-yellow-900">{{ $product->name }}</p>
                                <p class="text-sm text-gray-500">Qté : {{ $product->quantity }}</p>
                            </div>
                            <p class="font-semibold text-yellow-700">
                                {{ $product->price * $product->quantity }} Dhs
                            </p>
                        </li>
                    @endforeach
                </ul>
                <div class="text-right font-bold text-lg mt-4 text-yellow-800">
                    Total : {{ $total }} Dhs
>>>>>>> dbd077b (first commit Patesserie)
                </div>
            @endif
        </div>

<<<<<<< HEAD


        <!-- Formulaire de commande -->
        <div class="bg-white p-6 rounded-lg shadow">
            <form action="{{ route('order.panier') }}" method="POST">
                @csrf

                <h2 class="text-xl font-semibold mb-4">📦 Informations de contact</h2>
                <div class="mb-4">
                    <label class="block mb-1 font-medium">Numéro de téléphone *</label>
                    <div class="flex gap-2">
                        <span class="bg-gray-100 px-4 py-2 rounded border">+212</span>
                        <input type="tel" name="phone" required class="w-full border px-4 py-2 rounded focus:outline-none" placeholder="650-123456">
                    </div>
                </div>

                <h2 class="text-xl font-semibold pt-4 mb-2">🚚 Adresse de livraison</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1">Prénom *</label>
                        <input type="text" name="first_name" class="w-full border px-3 py-2 rounded" required>
                    </div>
                    <div>
                        <label class="block mb-1">Nom *</label>
                        <input type="text" name="last_name" class="w-full border px-3 py-2 rounded" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block mb-1">Adresse *</label>
                        <input type="text" name="address" class="w-full border px-3 py-2 rounded" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block mb-1">Appartement (optionnel)</label>
                        <input type="text" name="appartement" class="w-full border px-3 py-2 rounded">
                    </div>
                    <div>
                        <label class="block mb-1">Code postal</label>
                        <input type="text" name="postal_code" class="w-full border px-3 py-2 rounded">
                    </div>
                    <div>
                        <label class="block mb-1">Ville *</label>
                        <select name="city" class="w-full border px-3 py-2 rounded" required>
                            <option value="">Choisir une ville</option>
                            <option value="Agadir">Agadir</option>
                            <option value="Marrakech">Marrakech</option>
                            <option value="Casablanca">Casablanca</option>
                            <option value="Rabat">Rabat</option>
                            <option value="Tanger">Tanger</option>
                            <option value="Fès">Fès</option>
                            <option value="Meknès">Meknès</option>
                            <option value="Oujda">Oujda</option>
                            <option value="Essaouira">Essaouira</option>
                            <option value="Tétouan">Tétouan</option>
                            <option value="Safi">Safi</option>
                            <option value="Kénitra">Kénitra</option>
                            <option value="Beni Mellal">Beni Mellal</option>
                            <option value="Laayoune">Laayoune</option>
                            <option value="Dakhla">Dakhla</option>
                            <option value="El Jadida">El Jadida</option>
                        </select>
                    </div>
                </div>

                <div class="pt-4">
                    <h2 class="text-xl font-semibold mb-2">🚛 Mode de livraison</h2>
                    <label class="flex items-center space-x-2">
                        <input type="radio" name="shipping" value="domicile" checked>
                        <span>Livraison à votre maison</span>
                    </label>
                </div>

                <div class="pt-4">
                    <h2 class="text-xl font-semibold mb-2">💳 Mode de paiement</h2>
                    <label class="flex items-center space-x-2">
                        <input type="radio" name="payment" value="cash" checked>
                        <span>Paiement à la livraison</span>
                    </label>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded hover:bg-green-700 transition">
                        Commander maintenant
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
=======
        <!-- Formulaire -->
        <form action="{{ route('order.panier') }}" method="POST" class="space-y-6">
            @csrf
            <!-- Contact -->
            <div>
                <h2 class="text-xl font-semibold text-yellow-700 mb-2 text-center">Contact</h2>
            </div>
            <!-- Adresse -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <input type="text" name="first_name" placeholder="Prénom *" class="border px-3 py-2 rounded-lg focus:outline-yellow-700" required>
                <input type="text" name="last_name" placeholder="Nom *" class="border px-3 py-2 rounded-lg focus:outline-yellow-700" required>
                <select name="city" class="border px-3 py-2 rounded-lg focus:outline-yellow-700" required>
                    <option value="">Ville *</option>
                    <option value="Agadir">Agadir</option>
                </select>
                <div class="flex gap-2">
                    <span class="bg-gray-100 px-4 py-2 rounded-lg border">+212</span>
                    <input type="tel" name="phone" required class="w-full border px-4 py-2 rounded-lg focus:outline-yellow-700" placeholder="650-123456">
                </div>
                <input type="text" name="address" placeholder="Adresse *" class="sm:col-span-2 border px-3 py-2 rounded-lg focus:outline-yellow-700" required>
            </div>
            <!-- Bouton -->
            <button type="submit" class="w-full bg-yellow-600 text-white font-bold py-3 rounded-lg hover:bg-yellow-700 transition shadow-md">
                🎂 Commander maintenant
            </button>
        </form>
    </div>
</div>

<!-- AlpineJS pour la notification -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
         class="fixed top-5 right-5 z-50 bg-yellow-100 border border-yellow-300 text-yellow-800 mt-20 px-6 py-4 rounded-xl shadow-md">
        {{ session('success') }} <p class="text-sm pt-2">Nous vous contacterons bientôt.</p>
    </div>
@endif

>>>>>>> dbd077b (first commit Patesserie)
@endsection
