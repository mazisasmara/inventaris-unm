<?php

use App\Models\Laboratorium;
use App\Models\LoanAgreement;
use App\Models\PeminjamanLab;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;

new class extends Component
{
    public $laboratorium_id = '';
    public string $tujuan = '';
    public bool $menyetujui_ketentuan = false;

    #[Computed]
    public function laboratorium()
    {
        return Laboratorium::where('is_active', true)
            ->orderBy('nama')
            ->get();
    }

    protected function rules(): array
    {
        return [
            'laboratorium_id' => [
                'required',
                'integer',
                'exists:laboratorium,id',
            ],
            'tujuan' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
            'menyetujui_ketentuan' => ['accepted'],
        ];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        $lab = Laboratorium::where('is_active', true)
            ->findOrFail($validated['laboratorium_id']);

        DB::transaction(function () use ($validated, $lab) {
            $request = PeminjamanLab::create([
                'user_id' => Auth::id(),
                'laboratorium_id' => $lab->id,
                'tujuan' => $validated['tujuan'],
                'status' => 'menunggu',
            ]);

            LoanAgreement::create([
                'user_id' => Auth::id(),
                'loan_type' => 'laboratorium',
                'loan_id' => $request->id,
            ]);

        });

        $this->reset([
            'laboratorium_id',
            'tujuan',
            'menyetujui_ketentuan',
        ]);

        session()->flash(
            'success',
            'Pengajuan peminjaman laboratorium berhasil dikirim dan menunggu persetujuan admin.'
        );

    }

    #[Url(as: 'laboratorium')]
    public ?int $laboratoriumId = null;

    public function mount(): void
    {
        if ($this->laboratoriumId) {
            $this->laboratorium_id = (string) $this->laboratoriumId;
        }
    }

};
?>

<div class="mx-auto max-w-4xl space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
            Peminjaman Laboratorium
        </h1>
        <p class="mt-1 text-sm text-zinc-500">
            Ajukan penggunaan laboratorium.
        </p>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit="submit" class="space-y-6">

        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">

            <div class="space-y-5">

                {{-- Laboratorium --}}
                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Pilih Laboratorium
                    </label>

                    <select
                        wire:model.live="laboratorium_id"
                        class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-800"
                    >
                        <option value="">Pilih laboratorium</option>

                        @foreach ($this->laboratorium as $lab)
                            <option value="{{ $lab->id }}">
                                {{ $lab->nama }}
                                @if ($lab->lokasi)
                                    — {{ $lab->lokasi }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                    @error('laboratorium_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tujuan --}}
                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Tujuan Penggunaan
                    </label>

                    <textarea
                        wire:model="tujuan"
                        rows="4"
                        placeholder="Jelaskan tujuan penggunaan laboratorium..."
                        class="w-full rounded-lg border border-zinc-300 bg-white p-3 text-sm dark:border-zinc-700 dark:bg-zinc-800"
                    ></textarea>

                    @error('tujuan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="flex items-start gap-3 rounded-lg border border-zinc-200 p-4 text-sm text-zinc-700 dark:border-zinc-700 dark:text-zinc-300">
                        <input
                            type="checkbox"
                            wire:model="menyetujui_ketentuan"
                            class="mt-0.5 rounded border-zinc-300 text-blue-600 focus:ring-blue-500 dark:border-zinc-600"
                        >
                        <span>
                            Saya menyetujui ketentuan peminjaman dan bertanggung jawab menjaga, menggunakan, serta mengembalikan barang/fasilitas dengan baik. Saya akan mengikuti kebijakan kampus apabila terjadi kehilangan atau kerusakan.
                        </span>
                    </label>

                    @error('menyetujui_ketentuan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        <div class="flex justify-end">
            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="submit"
                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
            >
                <span wire:loading.remove wire:target="submit">
                    Kirim Pengajuan
                </span>

                <span wire:loading wire:target="submit">
                    Memproses...
                </span>
            </button>
        </div>

    </form>
</div>
