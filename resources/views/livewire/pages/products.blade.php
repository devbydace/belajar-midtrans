<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl" level="1">Katalog Buku</flux:heading>
            <flux:text variant="subtle" class="mt-1">Pilih buku terbaik untuk meningkatkan skill pemrograman Anda.</flux:text>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        @foreach($books as $book)
            <flux:card class="flex flex-col md:flex-row gap-6 p-6 overflow-hidden hover:shadow-lg transition-all duration-300">
                @if($book->cover_image)
                    <div class="w-full md:w-44 h-60 flex-shrink-0 rounded-lg overflow-hidden bg-zinc-100 dark:bg-zinc-900 shadow-sm border border-zinc-200/50 dark:border-zinc-800/50">
                        <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="w-full md:w-44 h-60 flex-shrink-0 rounded-lg bg-zinc-100 dark:bg-zinc-900 flex items-center justify-center border border-zinc-200/50 dark:border-zinc-800/50">
                        <flux:icon name="book-open" class="w-12 h-12 text-zinc-400" />
                    </div>
                @endif

                <div class="flex flex-col justify-between flex-1 min-w-0">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-4">
                            <flux:badge color="{{ $book->stock > 0 ? 'emerald' : 'rose' }}" size="sm" inset="top bottom">
                                {{ $book->stock > 0 ? 'Tersedia' : 'Stok Habis' }}
                            </flux:badge>
                            <span class="text-lg font-bold text-emerald-600 dark:text-emerald-400">
                                Rp {{ number_format($book->price, 0, ',', '.') }}
                            </span>
                        </div>
                        <flux:heading size="lg" level="2" class="truncate font-semibold">{{ $book->title }}</flux:heading>
                        <flux:text variant="subtle" class="text-sm line-clamp-4 leading-relaxed">
                            {{ $book->description }}
                        </flux:text>
                    </div>

                    <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800/60 flex items-center justify-between mt-4">
                        <flux:text class="text-xs text-zinc-500">Stok: {{ $book->stock }} pcs</flux:text>
                        @if($book->stock > 0)
                            <flux:button 
                                href="{{ route('checkout', $book) }}" 
                                variant="primary" 
                                icon="shopping-bag"
                            >
                                Beli Buku
                            </flux:button>
                        @else
                            <flux:button 
                                variant="primary" 
                                icon="shopping-bag"
                                disabled
                            >
                                Beli Buku
                            </flux:button>
                        @endif
                    </div>
                </div>
            </flux:card>
        @endforeach
    </div>
</div>
