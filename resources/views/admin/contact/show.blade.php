<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Message - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-purple-600 text-white py-6 shadow-lg">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center">
                    <h1 class="text-3xl font-bold">Contact Message</h1>
                    <div class="space-x-4">
                        <a href="{{ route('admin.contacts.index') }}" class="bg-white text-purple-600 px-4 py-2 rounded hover:bg-gray-100 transition">
                            ← Back to Messages
                        </a>
                        <a href="{{ url('/') }}" class="bg-white text-purple-600 px-4 py-2 rounded hover:bg-gray-100 transition">
                            View Portfolio
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <div class="container mx-auto px-4 py-8 max-w-4xl">
            <!-- Success Message -->
            @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded" role="alert">
                <p class="font-bold">Success!</p>
                <p>{{ session('success') }}</p>
            </div>
            @endif

            <!-- Message Card -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <!-- Header -->
                <div class="bg-purple-50 px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $contact->subject }}</h2>
                            <div class="flex items-center space-x-4 text-sm text-gray-600">
                                <span>From: <strong>{{ $contact->name }}</strong></span>
                                <span>•</span>
                                <span>{{ $contact->email }}</span>
                                <span>•</span>
                                <span>{{ $contact->created_at->format('M d, Y - h:i A') }}</span>
                            </div>
                        </div>
                        <div>
                            @if($contact->is_read)
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Read
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800">
                                    Unread
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Message Body -->
                <div class="px-6 py-8">
                    <div class="prose max-w-none">
                        <p class="text-gray-700 text-lg leading-relaxed whitespace-pre-wrap">{{ $contact->message }}</p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-between items-center">
                    <div class="space-x-4">
                        <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}" 
                           class="bg-purple-600 text-white px-6 py-2 rounded hover:bg-purple-700 transition inline-block">
                            Reply via Email
                        </a>

                        <form action="{{ route('admin.contacts.toggleRead', $contact) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-gray-200 text-gray-800 px-6 py-2 rounded hover:bg-gray-300 transition">
                                Mark as {{ $contact->is_read ? 'Unread' : 'Read' }}
                            </button>
                        </form>
                    </div>

                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this message?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded hover:bg-red-700 transition">
                            Delete Message
                        </button>
                    </form>
                </div>
            </div>

            <!-- Contact Info Card -->
            <div class="bg-white rounded-lg shadow-md mt-6 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Contact Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Name</p>
                        <p class="text-gray-900 font-medium">{{ $contact->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="text-gray-900 font-medium">
                            <a href="mailto:{{ $contact->email }}" class="text-purple-600 hover:underline">
                                {{ $contact->email }}
                            </a>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Received</p>
                        <p class="text-gray-900 font-medium">{{ $contact->created_at->format('F d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Time</p>
                        <p class="text-gray-900 font-medium">{{ $contact->created_at->format('h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
```

5. **Save** (Ctrl+S)

---

### Step 4: Refresh the page

Now go back to your browser and refresh:
```
http://localhost:8000/admin/contacts