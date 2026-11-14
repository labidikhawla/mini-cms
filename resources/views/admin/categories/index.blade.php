<x-layout>
    <x-slot:title>Catégories - Mini-CMS</x-slot:title>

    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-bold text-gray-900">Catégories</h1>
        <a href="{{ route('admin.categories.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Nouvelle catégorie</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm border-collapse">
            <thead class="border-b border-gray-200 text-gray-600">
                <tr>
                    <th scope="col" class="py-3 px-4 font-medium w-1/4">Nom</th>
                    <th scope="col" class="py-3 px-4 font-medium w-1/4">Slug</th>
                    <th scope="col" class="py-3 px-4 font-medium w-1/6">Articles</th>
                    <th scope="col" class="py-3 px-4 font-medium w-1/3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($categories as $category)
                    <tr class="align-top">
                        <td class="py-4 px-4 font-medium text-gray-900">{{ $category->name }}</td>
                        <td class="py-4 px-4 text-gray-600">{{ $category->slug }}</td>
                        <td class="py-4 px-4 text-gray-600">{{ $category->posts_count }}</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-md border border-indigo-600 px-3 py-1.5 text-xs font-medium text-indigo-600 hover:bg-indigo-50">Modifier</a>

                                <details class="relative">
                                    <summary class="cursor-pointer rounded-md border border-red-600 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 list-none text-center">Supprimer</summary>

                                    <div class="absolute right-0 z-10 mt-2 w-72 rounded-md border border-red-200 bg-white p-4 shadow-lg">
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                                            @csrf
                                            @method('DELETE')
                                            <p class="mb-3 text-xs text-red-900">Supprimer cette catégorie ? Ses articles resteront sans catégorie.</p>
                                            <button type="submit" class="w-full rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">Confirmer la suppression</button>
                                        </form>
                                    </div>
                                </details>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-gray-500">Aucune catégorie pour l'instant.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>