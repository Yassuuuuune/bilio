@extends('layouts.app')
@section('title', 'Modifier un livre')
@section('content')

    <!-- Main Content -->
    <main class="py-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-extrabold text-gray-900">Modifier un livre.</h2>
            </div>
                <!-- Form -->
                <div class="bg-white p-8 rounded-lg border border-gray-200 shadow-lg max-w-[800px] mx-auto">
                    <form class="space-y-6" action="{{ route('book.update', $book->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="designation" class="sr-only">Désignation</label>
                                <input type="text" name="designation" id="designation" value="{{ $book->designation }}" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Désignation">
                                @error('designation')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="type" class="sr-only">Type</label>
                                <input type="text" name="type" id="type" value="{{ $book->type }}" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Type">
                                @error('type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="langue" class="sr-only">Langue</label>
                                <input type="text" name="langue" id="langue" value="{{ $book->langue }}" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Langue">
                                @error('langue')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="editeur" class="sr-only">Editeur</label>
                                <input type="text" name="editeur" id="editeur" value="{{ $book->editeur }}" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Editeur">
                                @error('editeur')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="auteur" class="sr-only">Auteur</label>
                                <input type="text" name="auteur" id="auteur" value="{{ $book->auteur }}" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Auteur">
                                @error('auteur')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="prix" class="sr-only">Prix</label>
                                <input type="text" name="prix" id="prix" value="{{ $book->prix }}" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Prix">
                                @error('prix')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="cover" class="sr-only">Cover</label>
                                <div class="flex items-center gap-4">
                                    <div id="cover-display" class="w-full px-4 py-2 rounded-md bg-gray-100 border-gray-300 focus-within:ring-2 focus-within:ring-blue-500 flex items-center justify-between">
                                        <span id="cover-label" class="text-gray-700">Choose book cover</span>
                                        <button type="button" data-file-trigger class="ml-4 inline-flex items-center px-3 py-2 border-gray-300 rounded-md bg-white text-sm text-gray-700 cursor-pointer">Choose file</button>
                                    </div>
                                    <input type="file" name="cover" id="cover" class="sr-only">
                                </div>
                                @error('cover')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="categorie" class="sr-only">Categorie</label>
                                <input type="text" value="{{ $book->categorie }}" name="categorie" id="categorie" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Categorie">
                                @error('categorie')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div>
                            <label for="description" class="sr-only">Description</label>
                            <textarea id="description" name="description" rows="8" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Description ...">{{ $book->description }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <button type="submit" class="px-6 py-3 cursor-pointer border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">Modifier</button>
                        </div>
                    </form>
                </div>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var coverInput = document.getElementById('cover');
            var coverLabel = document.getElementById('cover-label');
            document.querySelectorAll('[data-file-trigger]').forEach(function (el) {
                el.addEventListener('click', function () { coverInput.click(); });
            });
            coverInput.addEventListener('change', function () {
                if (coverInput.files && coverInput.files.length > 0) {
                    coverLabel.textContent = "book cover chosen";
                } else {
                    coverLabel.textContent = "Choose book cover";
                }
            });
        });
    </script>
@endsection
