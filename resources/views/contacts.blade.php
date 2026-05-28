<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
    </style>
    <title>Contacts</title>
</head>
<body class="bg-[#FFF5F7] min-h-screen py-12 px-4 relative overflow-x-hidden">
    
    <!-- Subtle Background Decoration -->
    <div class="fixed top-[-10%] right-[-5%] w-96 h-96 bg-pink-200 rounded-full blur-[120px] opacity-30 pointer-events-none"></div>
    <div class="fixed bottom-[-10%] left-[-5%] w-96 h-96 bg-rose-200 rounded-full blur-[120px] opacity-30 pointer-events-none"></div>

    <div class="max-w-4xl mx-auto relative z-10">
        <!-- Header -->
        <div class="mb-12 text-center md:text-left">
            <h1 class="text-5xl font-bold text-slate-800 mb-3 tracking-tight">My Contacts</h1>
            <p class="text-pink-400 font-medium text-lg">Manage your professional network with love</p>
        </div>
        
        <!-- Contact Grid -->
        <div class="grid gap-6 md:grid-cols-2">
            @forelse($contacts as $contact)
                <div class="glass-card p-6 rounded-3xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(219,39,119,0.1)] hover:border-pink-100 transition-all duration-500 flex items-center gap-5 group">
                    <!-- Aesthetic Avatar -->
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-pink-200 to-rose-300 flex items-center justify-center text-white font-bold text-2xl shadow-lg group-hover:rotate-3 transition-transform">
                        {{ substr($contact['name'] ?? 'U', 0, 1) }}
                    </div>
                    
                    <!-- Details -->
                    <div class="flex-grow">
                        <h2 class="font-bold text-slate-700 text-lg group-hover:text-pink-600 transition-colors">{{ $contact['name'] ?? 'No Name' }}</h2>
                        
                        <div class="mt-2 space-y-1">
                            <p class="text-sm text-slate-500 flex items-center gap-2">
                                <i class="fas fa-heart text-pink-400 text-xs"></i> {{ $contact['email'] ?? 'No email' }}
                            </p>
                            <p class="text-sm text-slate-500 flex items-center gap-2">
                                <i class="fas fa-star text-pink-400 text-xs"></i> {{ $contact['phone'] ?? 'No phone' }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center bg-white/50 backdrop-blur-md rounded-3xl border border-white shadow-sm">
                    <i class="fas fa-magic text-4xl text-pink-300 mb-4 animate-bounce"></i>
                    <p class="text-pink-400 font-medium">No contacts found in your database.</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>