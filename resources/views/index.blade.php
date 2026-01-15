<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ma TodoList</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-indigo-500 to-purple-600 min-h-screen flex items-center justify-center">

    <div class="bg-white w-full max-w-xl rounded-2xl shadow-2xl p-6">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                📝 Ma TodoList
            </h1>
            <span class="text-sm text-gray-500">
                {{ now()->format('d/m/Y') }}
            </span>
        </div>

        <!-- Formulaire -->
        <form method="POST" action="{{ route('todolist.store') }}" class="flex gap-2 mb-6">
            @csrf
            <input 
                type="text" 
                name="title" 
                placeholder="Ajouter une tâche..."
                class="flex-1 rounded-xl border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                required
            >
            <button 
                type="submit"
                class="bg-indigo-600 text-white px-4 py-2 rounded-xl hover:bg-indigo-700 transition"
            >
                Ajouter
            </button>
        </form>

        <!-- Liste -->
        <ul class="space-y-3">
            @foreach($todolist as $todolist)
                <li class="flex items-center justify-between bg-gray-50 p-4 rounded-xl shadow-sm">
                    
                    <div class="flex items-center gap-3">
                        <form method="POST" action="{{ route('todolist.update', $todolist) }}">
                            @csrf
                            @method('PUT')
                            <input 
                                type="checkbox"
                                onchange="this.form.submit()"
                                name="is_completed"
                                value="1"
                                {{ $todolist->is_completed ? 'checked' : '' }}
                                class="w-5 h-5 text-indigo-600"
                            >
                        </form>

                        <span class="{{ $todolist->is_completed ? 'line-through text-gray-400' : 'text-gray-800' }}">
                            {{ $todolist->title }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('todolist.destroy', $todolist) }}">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500 hover:text-red-700 transition">
                            ✕
                        </button>
                    </form>
                </li>
            @endforeach
        </ul>

    </div>

</body>
</html>
