<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">🧾 Transaksi Baru</h2>
            <a href="{{ route('transactions.index') }}" class="px-4 py-2 rounded-lg border text-gray-700 hover:bg-gray-50">Kembali</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 text-red-700 px-4 py-3">
                    <ul class="list-disc ps-5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('transactions.store') }}" method="POST" id="trxForm" class="bg-white rounded-2xl shadow p-6">
                @csrf

                <div class="grid sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Tanggal Transaksi</label>
                        <input type="datetime-local" name="transacted_at"
                               value="{{ now()->format('Y-m-d\TH:i') }}"
                               class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-200">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm text-gray-600 mb-1">Catatan (opsional)</label>
                        <input type="text" name="notes" placeholder="Catatan singkat…"
                               class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-200">
                    </div>
                </div>

                <div class="mt-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-gray-900">Daftar Item</h3>
                        <button type="button" id="addRow"
                                class="px-3 py-2 rounded-lg border text-gray-700 hover:bg-gray-50">
                            + Tambah Baris
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left">Produk</th>
                                    <th class="px-3 py-2 text-left w-28">Harga</th>
                                    <th class="px-3 py-2 text-left w-24">Qty</th>
                                    <th class="px-3 py-2 text-left w-28">Diskon</th>
                                    <th class="px-3 py-2 text-left w-32">Subtotal</th>
                                    <th class="px-3 py-2 w-12"></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody" class="divide-y">
                                <!-- Baris dinamis -->
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex flex-col items-end gap-2 text-lg">
                        <div>
                            <span class="text-gray-600 me-2">Subtotal:</span>
                            <span id="subtotalEl" class="font-semibold text-gray-800">Rp 0</span>
                        </div>
                        <div>
                            <span class="text-gray-600 me-2">Total Diskon:</span>
                            <span id="discountEl" class="font-semibold text-red-600">Rp 0</span>
                        </div>
                        <div>
                            <span class="text-gray-600 me-2">Total Bayar:</span>
                            <span id="grandTotal" class="font-bold text-blue-700">Rp 0</span>
                        </div>
                    </div>

                    <p class="mt-3 text-sm text-gray-500">
                        💡 <strong>Catatan Diskon:</strong> Setiap pembelian produk mendapat potongan Rp1.000 per pcs.
                        Contoh: beli 5 pcs → diskon Rp5.000 otomatis diterapkan.
                    </p>
                </div>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <button type="reset" class="px-4 py-2 rounded-lg border text-gray-700 hover:bg-gray-50">
                        Reset
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-lg border text-gray-700 hover:bg-gray-50">
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Template baris item --}}
    <template id="rowTemplate">
        <tr class="item-row">
            <td class="px-3 py-2">
                <select name="items[IDX][product_id]" class="productSelect w-full rounded border-gray-300">
                    <option value="">— pilih produk —</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" data-price="{{ $p->price }}" data-stock="{{ $p->stock }}">
                            {{ $p->name }} — stok: {{ $p->stock }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td class="px-3 py-2">
                <input type="text" class="priceInput w-full rounded border-gray-300 bg-gray-50" value="0" readonly>
            </td>
            <td class="px-3 py-2">
                <input type="number" name="items[IDX][qty]" class="qtyInput w-full rounded border-gray-300" min="1" value="1">
            </td>
            <td class="px-3 py-2">
                <input type="text" class="discountDisplay w-full rounded border-gray-300 bg-gray-50 text-red-600" value="0" readonly>
                <input type="hidden" name="items[IDX][discount]" class="discountHidden" value="0">
            </td>
            <td class="px-3 py-2">
                <input type="text" class="subtotalInput w-full rounded border-gray-300 bg-gray-50" value="0" readonly>
            </td>
            <td class="px-3 py-2 text-right">
                <button type="button" class="removeRow text-red-600 hover:text-red-700">Hapus</button>
            </td>
        </tr>
    </template>

    <script>
        (function () {
            const body = document.getElementById('itemsBody');
            const addBtn = document.getElementById('addRow');
            const tpl = document.getElementById('rowTemplate').innerHTML;
            const subtotalEl = document.getElementById('subtotalEl');
            const discountEl = document.getElementById('discountEl');
            const grandTotalEl = document.getElementById('grandTotal');
            let idx = 0;

            function formatRp(n){
                n = Number(n||0);
                return 'Rp ' + n.toLocaleString('id-ID');
            }

            function recalcRow(tr) {
                const select = tr.querySelector('.productSelect');
                const price  = Number(select.selectedOptions[0]?.dataset.price || 0);
                const stock  = Number(select.selectedOptions[0]?.dataset.stock || 0);
                const qtyEl  = tr.querySelector('.qtyInput');
                let qty      = Number(qtyEl.value || 0);

                if (qty < 1) qty = 1;
                if (stock > 0 && qty > stock) qty = stock;
                qtyEl.value = qty;

                // aturan diskon otomatis = Rp1.000 per pcs
                const discount = qty * 1000;
                const subtotal = (price * qty) - discount;

                tr.querySelector('.priceInput').value = price.toLocaleString('id-ID');
                tr.querySelector('.discountDisplay').value = discount.toLocaleString('id-ID');
                tr.querySelector('.discountHidden').value = discount;
                tr.querySelector('.subtotalInput').value = subtotal.toLocaleString('id-ID');

                recalcGrand();
            }

            function recalcGrand() {
                let sumSubtotal = 0;
                let sumDisc = 0;

                body.querySelectorAll('.item-row').forEach(tr => {
                    const select = tr.querySelector('.productSelect');
                    const price  = Number(select.selectedOptions[0]?.dataset.price || 0);
                    const qty    = Number(tr.querySelector('.qtyInput').value || 0);
                    const disc   = Number(tr.querySelector('.discountHidden').value || 0);

                    sumSubtotal += price * qty;
                    sumDisc += disc;
                });

                subtotalEl.textContent = formatRp(sumSubtotal);
                discountEl.textContent = formatRp(sumDisc);
                grandTotalEl.textContent = formatRp(sumSubtotal - sumDisc);
            }

            function wireRow(tr) {
                tr.querySelector('.productSelect').addEventListener('change', () => recalcRow(tr));
                tr.querySelector('.qtyInput').addEventListener('input', () => recalcRow(tr));
                tr.querySelector('.removeRow').addEventListener('click', () => {
                    tr.remove();
                    recalcGrand();
                });
            }

            function addRow() {
                const html = tpl.replaceAll('IDX', idx++);
                const wrapper = document.createElement('tbody');
                wrapper.innerHTML = html.trim();
                const tr = wrapper.firstElementChild;
                body.appendChild(tr);
                wireRow(tr);
            }

            addRow(); // minimal 1 baris
            addBtn.addEventListener('click', addRow);
        })();
    </script>
</x-app-layout>