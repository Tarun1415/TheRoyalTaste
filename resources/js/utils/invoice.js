import { jsPDF } from 'jspdf';
import autoTable from 'jspdf-autotable';
import { formatDateTime } from './formatTime';

function pdfMoney(value) {
    const num = Number(value || 0);
    return `Rs. ${num.toFixed(2)}`;
}

export function downloadOrderInvoicePdf(order) {
    if (!order) return;

    const doc = new jsPDF({
        orientation: 'portrait',
        unit: 'mm',
        format: 'a4',
    });

    const pageWidth = doc.internal.pageSize.getWidth();

    // Charcoal & Orange Header Band
    doc.setFillColor(28, 25, 23);
    doc.rect(0, 0, pageWidth, 38, 'F');

    doc.setFillColor(234, 88, 12);
    doc.rect(0, 38, pageWidth, 2.2, 'F');

    doc.setTextColor(255, 255, 255);
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(20);
    doc.text('THE ROYAL TASTE', 14, 17);

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(9);
    doc.setTextColor(253, 186, 116);
    doc.text('Fine Indian Dining & Modern Tandoor · Connaught Courtyard', 14, 24);
    doc.setTextColor(214, 211, 209);
    doc.text('GSTIN: 07AABCT1234F1Z5  |  FSSAI: 13324001001234', 14, 30);

    doc.setTextColor(255, 255, 255);
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(13);
    doc.text('TAX INVOICE', pageWidth - 14, 18, { align: 'right' });
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(9);
    doc.text(`Invoice: INV-${order.order_number}`, pageWidth - 14, 25, { align: 'right' });
    doc.text(`Date: ${formatDateTime(order.created_at)}`, pageWidth - 14, 31, { align: 'right' });

    // Customer & Payment Info Cards
    doc.setFillColor(250, 248, 245);
    doc.setDrawColor(231, 229, 228);
    doc.roundedRect(14, 47, pageWidth - 28, 34, 3, 3, 'FD');

    doc.setTextColor(120, 113, 108);
    doc.setFontSize(8);
    doc.setFont('helvetica', 'bold');
    doc.text('BILLED TO (GUEST)', 19, 54);
    doc.text('PAYMENT & ORDER INFO', pageWidth / 2 + 4, 54);

    doc.setTextColor(28, 25, 23);
    doc.setFontSize(10);
    doc.text(order.customer_name || 'Guest', 19, 61);
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(9);
    doc.text(`Phone: ${order.phone || '-'}`, 19, 67);
    doc.text(`Table Number: Table ${order.table_number}`, 19, 73);

    const methodLabel = order.payment_method === 'online' ? 'Online (Razorpay)' : 'Pay at Counter';
    const paymentStatusLabel = String(order.payment_status || 'pending').toUpperCase();
    doc.setFont('helvetica', 'bold');
    doc.text(`Order #: ${order.order_number}  (${paymentStatusLabel})`, pageWidth / 2 + 4, 61);
    doc.setFont('helvetica', 'normal');
    doc.text(`Method: ${methodLabel}`, pageWidth / 2 + 4, 67);
    doc.text(
        `Txn ID: ${order.razorpay_payment_id || 'Counter Settlement'}`,
        pageWidth / 2 + 4,
        73
    );

    // Items Table
    const rows = (order.items || []).map((item, idx) => [
        String(idx + 1),
        item.instructions ? `${item.name}\nNote: ${item.instructions}` : item.name,
        String(item.quantity),
        pdfMoney(item.price),
        pdfMoney(item.line_total ?? item.price * item.quantity),
    ]);

    autoTable(doc, {
        startY: 88,
        head: [['#', 'Dish Description', 'Qty', 'Rate', 'Amount']],
        body: rows,
        theme: 'grid',
        headStyles: {
            fillColor: [28, 25, 23],
            textColor: [255, 255, 255],
            fontStyle: 'bold',
            fontSize: 9,
        },
        bodyStyles: {
            fontSize: 9,
            textColor: [41, 37, 36],
            cellPadding: 3.5,
        },
        columnStyles: {
            0: { cellWidth: 12, halign: 'center' },
            1: { cellWidth: 'auto' },
            2: { cellWidth: 16, halign: 'center' },
            3: { cellWidth: 30, halign: 'right' },
            4: { cellWidth: 32, halign: 'right', fontStyle: 'bold' },
        },
        margin: { left: 14, right: 14 },
    });

    // Totals Breakdown Box
    const finalY = doc.lastAutoTable.finalY + 8;
    const boxX = pageWidth - 88;
    const boxW = 74;
    const halfTax = Number(order.tax || 0) / 2;

    doc.setFillColor(250, 248, 245);
    doc.setDrawColor(231, 229, 228);
    doc.roundedRect(boxX, finalY, boxW, 38, 3, 3, 'FD');

    doc.setFontSize(9);
    doc.setFont('helvetica', 'normal');
    doc.setTextColor(87, 83, 78);

    doc.text('Item Subtotal', boxX + 5, finalY + 8);
    doc.text(pdfMoney(order.subtotal), boxX + boxW - 5, finalY + 8, { align: 'right' });

    doc.text('CGST (2.5%)', boxX + 5, finalY + 15);
    doc.text(pdfMoney(halfTax), boxX + boxW - 5, finalY + 15, { align: 'right' });

    doc.text('SGST (2.5%)', boxX + 5, finalY + 22);
    doc.text(pdfMoney(halfTax), boxX + boxW - 5, finalY + 22, { align: 'right' });

    doc.setDrawColor(214, 211, 209);
    doc.line(boxX + 5, finalY + 26, boxX + boxW - 5, finalY + 26);

    doc.setFont('helvetica', 'bold');
    doc.setFontSize(11);
    doc.setTextColor(234, 88, 12);
    doc.text('Grand Total', boxX + 5, finalY + 33);
    doc.text(pdfMoney(order.total), boxX + boxW - 5, finalY + 33, { align: 'right' });

    // Footer
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(8.5);
    doc.setTextColor(120, 113, 108);
    doc.text(
        'Thank you for dining at The Royal Taste! This is a computer-generated GST invoice.',
        pageWidth / 2,
        finalY + 52,
        { align: 'center' }
    );

    doc.save(`TheRoyalTaste-Invoice-${order.order_number}.pdf`);
}
