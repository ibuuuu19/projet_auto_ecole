{{--
Vue de contact moderne et sombre
Utilise le layout principal et le composant x-form-group
--}}

@extends('layouts.app') {{-- Assurez-vous d'utiliser votre propre layout ici --}}

@section('title', 'Nous Contacter')

@section('content')

<div class="min-h-screen bg-gray-900 flex flex-col items-center py-12 px-4 sm:px-6 lg:px-8">
<div class="max-w-4xl w-full space-y-8 bg-gray-800 p-10 rounded-xl shadow-2xl">

    <div class="text-center">
        <h1 class="text-4xl font-extrabold text-white">
            Contactez-Nous
        </h1>
        <p class="mt-2 text-lg text-gray-400">
            Nous sommes ravis de vous entendre. Envoyez-nous un message !
        </p>
    </div>

    {{-- Section des messages flash (Succès/Erreur) --}}
    @if (session('success'))
        <div class="bg-green-500 text-white p-4 rounded-lg text-center font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-600 text-white p-4 rounded-lg text-center font-semibold">
            {{ session('error') }}
        </div>
    @endif

    {{-- Début du formulaire --}}
    <form 
        class="mt-8 space-y-6" 
        action="{{ route('contact.send') }}" 
        method="POST"
    >
        @csrf {{-- Jeton de sécurité CSRF obligatoire pour les formulaires POST --}}
        
        <div class="rounded-md shadow-sm -space-y-px">
            
            {{-- Ligne pour Nom et Email (responsive) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                
                {{-- Champ Nom --}}
                <x-form-group 
                    name="name" 
                    label="Nom Complet" 
                    placeholder="Votre nom"
                    type="text"
                    required="true" 
                    autofocus="true" 
                />

                {{-- Champ Email --}}
                <x-form-group 
                    name="email" 
                    label="Adresse Email" 
                    placeholder="email@example.com"
                    type="email"
                    required="true"
                />
            </div>

            {{-- Champ Sujet --}}
            <div class="mb-6">
                <x-form-group 
                    name="subject" 
                    label="Sujet" 
                    placeholder="Objet de votre message"
                    type="text"
                    required="true"
                />
            </div>

            {{-- Champ Message (Textarea) --}}
            <div class="mb-6">
                <label for="message" class="block text-sm font-medium text-gray-300 mb-2">
                    Message <span class="text-red-500">*</span>
                </label>
                <textarea 
                    id="message" 
                    name="message" 
                    rows="4" 
                    required
                    placeholder="Écrivez votre message ici..."
                    class="w-full px-4 py-3 bg-gray-700 border rounded-lg text-white focus:ring-1 transition duration-150 placeholder-gray-400
                           @error('message') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-600 focus:border-indigo-400 focus:ring-indigo-400 @enderror"
                >{{ old('message') }}</textarea>
                
                @error('message') 
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p> 
                @enderror
            </div>
        </div>

        {{-- Bouton d'envoi --}}
        <div>
            <button type="submit" 
                    class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.8 4.7L18.6 8M19 5H5a2 2 0 00-2 2v10a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2z"></path></svg>
                Envoyer le Message
            </button>
        </div>
    </form>
</div>


</div>
@endsection