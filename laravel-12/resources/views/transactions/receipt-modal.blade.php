<!-- Transaction Receipt / Detail Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="receiptModalLabel">Detail Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="receiptContent">
                <div class="text-center mb-3">
                    <h5 class="mb-0 fw-bold">ZieMarket</h5>
                    <small class="text-body-secondary">Struk Pembelian</small>
                </div>
                <table class="table table-sm table-borderless small mb-2">
                    <tr>
                        <td class="text-body-secondary">Invoice</td>
                        <td class="text-end fw-semibold" id="receiptInvoice">-</td>
                    </tr>
                    <tr>
                        <td class="text-body-secondary">Tanggal</td>
                        <td class="text-end" id="receiptDate">-</td>
                    </tr>
                    <tr>
                        <td class="text-body-secondary">Member</td>
                        <td class="text-end" id="receiptMember">-</td>
                    </tr>
                    <tr>
                        <td class="text-body-secondary">Metode</td>
                        <td class="text-end" id="receiptMethod">-</td>
                    </tr>
                    <tr>
                        <td class="text-body-secondary">Status</td>
                        <td class="text-end" id="receiptStatus">-</td>
                    </tr>
                </table>
                <hr class="my-2" />
                <table class="table table-sm small mb-2">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="receiptItems"></tbody>
                </table>
                <hr class="my-2" />
                <table class="table table-sm table-borderless small mb-0">
                    <tr>
                        <td>Subtotal</td>
                        <td class="text-end" id="receiptSubtotal">Rp 0</td>
                    </tr>
                    <tr>
                        <td>Diskon</td>
                        <td class="text-end text-danger" id="receiptDiscount">Rp 0</td>
                    </tr>
                    <tr class="fw-bold fs-6">
                        <td>Total</td>
                        <td class="text-end" id="receiptTotal">Rp 0</td>
                    </tr>
                    <tr>
                        <td>Bayar</td>
                        <td class="text-end" id="receiptPaid">Rp 0</td>
                    </tr>
                    <tr>
                        <td>Kembalian</td>
                        <td class="text-end text-success" id="receiptChange">Rp 0</td>
                    </tr>
                </table>
                <div id="receiptNotesWrapper" class="mt-2 pt-2 border-top small text-body-secondary d-none">
                    <strong>Catatan:</strong> <span id="receiptNotes"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" id="printReceiptBtn">
                    <i class="bi bi-printer me-1" aria-hidden="true"></i>
                    Print Struk
                </button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
