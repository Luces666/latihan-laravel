<script>
    window.MasterData = {
        csrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        },
        escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, (char) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[char]));
        },
        formatRupiah(value) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value ?? 0));
        },
        showAlert(type, message) {
            const container = document.getElementById('alert-container');
            if (!container) {
                return;
            }
            const icon = type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle';
            const safeMessage = this.escapeHtml(message);
            container.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="bi ${icon} me-1" aria-hidden="true"></i>
                    ${safeMessage}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
        },
        async deleteRecord({ url, label, table }) {
            if (!confirm(`Yakin ingin menghapus ${label}?`)) {
                return;
            }

            try {
                const response = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': this.csrfToken(),
                        'Accept': 'application/json',
                    },
                });
                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    this.showAlert('danger', payload.message || 'Gagal menghapus data.');
                    return;
                }

                this.showAlert('success', payload.message || 'Data berhasil dihapus.');
                table.setData();
            } catch {
                this.showAlert('danger', 'Terjadi kesalahan jaringan saat menghapus data.');
            }
        },
        bindTabulatorTools(table, gridId, filterInputId, filePrefix) {
            table.on('tableBuilt', () => {
                const grid = document.getElementById(gridId);
                if (!grid) {
                    return;
                }
                grid.removeAttribute('aria-owns');
                grid.querySelector('.tabulator-tableholder')?.setAttribute('role', 'rowgroup');
                grid.querySelector('.tabulator-table')?.setAttribute('role', 'presentation');
            });

            table.on('renderComplete', () => {
                document.querySelectorAll('#table-pagination button').forEach((button) => {
                    button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
                });
            });

            const filterInput = document.getElementById(filterInputId);
            if (filterInput) {
                filterInput.addEventListener('input', (e) => {
                    const value = e.target.value.trim();
                    if (value) {
                        table.setFilter(this.buildSearchFilter(value));
                    } else {
                        table.clearFilter();
                    }
                });
            }

            document.getElementById('export-csv')?.addEventListener('click', () => table.download('csv', `${filePrefix}.csv`));
            document.getElementById('export-json')?.addEventListener('click', () => table.download('json', `${filePrefix}.json`));
            document.getElementById('print-table')?.addEventListener('click', () => table.print(false, true));
        },
        buildSearchFilter(query) {
            const needle = query.toLowerCase();
            return (data) => Object.values(data).some((val) =>
                val !== null && val !== undefined && String(val).toLowerCase().includes(needle)
            );
        },
        showReceipt(order) {
            const setText = (id, text) => {
                const el = document.getElementById(id);
                if (el) {
                    el.textContent = text;
                }
            };

            const dateStr = order.ordered_at_label
                || (order.ordered_at
                    ? new Date(order.ordered_at).toLocaleString('id-ID', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit',
                    })
                    : '-');

            setText('receiptInvoice', order.invoice_number || '-');
            setText('receiptDate', dateStr);
            setText('receiptMember', order.member_name || order.member?.name || 'Walk-in / Umum');
            setText('receiptMethod', order.payment_method || '-');
            setText('receiptStatus', order.status || '-');
            setText('receiptSubtotal', this.formatRupiah(order.subtotal));
            setText('receiptDiscount', '- ' + this.formatRupiah(order.discount));
            setText('receiptTotal', this.formatRupiah(order.total));
            setText('receiptPaid', this.formatRupiah(order.paid_amount));
            setText('receiptChange', this.formatRupiah(order.change_amount));

            const tbody = document.getElementById('receiptItems');
            if (tbody) {
                tbody.innerHTML = (order.items || []).map((item) => `
                    <tr>
                        <td>
                            <div>${this.escapeHtml(item.product_name)}</div>
                            <small class="text-body-secondary">${this.formatRupiah(item.price)}</small>
                        </td>
                        <td class="text-center">${Number(item.quantity ?? 0)}</td>
                        <td class="text-end">${this.formatRupiah(item.subtotal)}</td>
                    </tr>
                `).join('');
            }

            const notesWrapper = document.getElementById('receiptNotesWrapper');
            if (notesWrapper) {
                if (order.notes) {
                    setText('receiptNotes', order.notes);
                    notesWrapper.classList.remove('d-none');
                } else {
                    notesWrapper.classList.add('d-none');
                }
            }

            const modalEl = document.getElementById('receiptModal');
            if (modalEl) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        },
        bindPrintReceipt() {
            const btn = document.getElementById('printReceiptBtn');
            if (!btn) {
                return;
            }
            btn.addEventListener('click', () => {
                const content = document.getElementById('receiptContent')?.innerHTML;
                if (!content) {
                    return;
                }
                const printWin = window.open('', '_blank', 'width=420,height=640');
                if (!printWin) {
                    return;
                }

                const doc = printWin.document;
                doc.title = 'Struk ZieMarket';

                const link = doc.createElement('link');
                link.rel = 'stylesheet';
                link.href = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css';
                doc.head.appendChild(link);

                const style = doc.createElement('style');
                style.textContent = 'body { padding: 16px; max-width: 380px; margin: auto; }';
                doc.head.appendChild(style);

                doc.body.innerHTML = content;

                const triggerPrint = () => {
                    printWin.focus();
                    printWin.print();
                    printWin.close();
                };

                link.addEventListener('load', triggerPrint, { once: true });
                link.addEventListener('error', triggerPrint, { once: true });
            });
        },
    };
</script>
