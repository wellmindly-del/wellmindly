document.addEventListener("DOMContentLoaded", function () {

    function csvCallback() {
        const rows = Array.from(tableEl.querySelectorAll("tr"))
            .map(row => Array.from(row.querySelectorAll("th, td")).map(cell => cell.innerText));
    
        const csv = Papa.unparse(rows); // Generate CSV
        const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
        const a = document.createElement("a");
        a.href = URL.createObjectURL(blob);
        a.download = "table.csv";
        a.click();
    }

    function pdfCallback() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
    
        const headers = Array.from(tableEl.querySelectorAll('thead th')).map(th => th.innerText);
        const rows = Array.from(tableEl.querySelectorAll('tbody tr')).map(tr =>
            Array.from(tr.querySelectorAll('td')).map(td => td.innerText)
        );
    
        doc.autoTable({
            head: [headers],
            body: rows,
            startY: 20,
            styles: { fontSize: 10 },
            headStyles: { fillColor: [37, 99, 235], textColor: 255 }
        });
    
        doc.save('table.pdf');
    }
    
    

    const tableEl = document.getElementById("search-table");

    if (tableEl && typeof simpleDatatables.DataTable !== 'undefined') {
        const dataTable = new simpleDatatables.DataTable(tableEl, {
            searchable: true,
            sortable: false
        });

        // Create toolbar container
        const toolbar = document.createElement("div");
        toolbar.className = "flex gap-2";
        toolbar.id = "downloadtools";

        // Utility to create icon buttons
        function createBtn(iconHTML, color, callback, title) {
            const btn = document.createElement("button");
            btn.innerHTML = iconHTML;
            btn.className = `px-3 py-1.5 rounded hover:brightness-90 ${color}`;
            btn.title = title;
            btn.addEventListener("click", callback);
            return btn;
        }

        // CSV button (PapaParse)
        const csvBtn = createBtn('📄', "bg-slate-200  text-white", csvCallback, "Download CSV");
        // PDF button (jsPDF)
        const pdfBtn = createBtn('📝', "bg-slate-200  text-white", pdfCallback, "Download PDF");



        // JSON Button
        const jsonBtn = createBtn(
            '🗂️',
            "bg-slate-200 text-white",
            () => {
                const json = JSON.stringify(dataTable.data, null, 2);
                const blob = new Blob([json], { type: "application/json" });
                const a = document.createElement("a");
                a.href = URL.createObjectURL(blob);
                a.download = "table.json";
                a.click();
            },
            "Download JSON"
        );


        // Print Button
        const printBtn = createBtn(
            '🖨️',
            "bg-slate-200  text-white",
            () => {
                const newWin = window.open("");
                newWin.document.write("<html><head><title>Print Table</title>");
                newWin.document.write('<style>table{border-collapse:collapse;width:100%;} th, td{border:1px solid #ddd;padding:8px;} th{background:#2563eb;color:#fff;}</style>');
                newWin.document.write("</head><body>");
                newWin.document.write(tableEl.outerHTML);
                newWin.document.write("</body></html>");
                newWin.document.close();
                newWin.print();
            },
            "Print Table"
        );

        // Excel Button
        const excelBtn = createBtn(
            '📊',
            "bg-slate-200 text-white",
            () => {
                const wb = XLSX.utils.book_new();
                const ws_data = [
                    Array.from(tableEl.querySelectorAll('thead th')).map(th => th.innerText),
                    ...Array.from(tableEl.querySelectorAll('tbody tr')).map(tr =>
                        Array.from(tr.querySelectorAll('td')).map(td => td.innerText)
                    )
                ];
                const ws = XLSX.utils.aoa_to_sheet(ws_data);
                XLSX.utils.book_append_sheet(wb, ws, "Sheet1");
                XLSX.writeFile(wb, "table.xlsx");
            },
            "Download Excel"
        );

        // Append all buttons to toolbar
        [csvBtn, jsonBtn, pdfBtn, printBtn, excelBtn].forEach(btn => toolbar.appendChild(btn));

        // Insert toolbar above table
        tableEl.parentNode.insertBefore(toolbar, tableEl);
    }


});


function reinisializetable(){
    const tableEl = document.getElementById("search-table");

    if (tableEl && typeof simpleDatatables.DataTable !== 'undefined') {
        const dataTable = new simpleDatatables.DataTable(tableEl, {
            searchable: true,
            sortable: false
        });

        // Create toolbar container
        const toolbar = document.createElement("div");
        toolbar.className = "flex gap-2";
        toolbar.id = "downloadtools";

        // Utility to create icon buttons
        function createBtn(iconHTML, color, callback, title) {
            const btn = document.createElement("button");
            btn.innerHTML = iconHTML;
            btn.className = `px-3 py-1.5 rounded hover:brightness-90 ${color}`;
            btn.title = title;
            btn.addEventListener("click", callback);
            return btn;
        }

        // CSV button (PapaParse)
        const csvBtn = createBtn('📄', "bg-slate-200  text-white", csvCallback, "Download CSV");
        // PDF button (jsPDF)
        const pdfBtn = createBtn('📝', "bg-slate-200  text-white", pdfCallback, "Download PDF");



        // JSON Button
        const jsonBtn = createBtn(
            '🗂️',
            "bg-slate-200 text-white",
            () => {
                const json = JSON.stringify(dataTable.data, null, 2);
                const blob = new Blob([json], { type: "application/json" });
                const a = document.createElement("a");
                a.href = URL.createObjectURL(blob);
                a.download = "table.json";
                a.click();
            },
            "Download JSON"
        );


        // Print Button
        const printBtn = createBtn(
            '🖨️',
            "bg-slate-200  text-white",
            () => {
                const newWin = window.open("");
                newWin.document.write("<html><head><title>Print Table</title>");
                newWin.document.write('<style>table{border-collapse:collapse;width:100%;} th, td{border:1px solid #ddd;padding:8px;} th{background:#2563eb;color:#fff;}</style>');
                newWin.document.write("</head><body>");
                newWin.document.write(tableEl.outerHTML);
                newWin.document.write("</body></html>");
                newWin.document.close();
                newWin.print();
            },
            "Print Table"
        );

        // Excel Button
        const excelBtn = createBtn(
            '📊',
            "bg-slate-200 text-white",
            () => {
                const wb = XLSX.utils.book_new();
                const ws_data = [
                    Array.from(tableEl.querySelectorAll('thead th')).map(th => th.innerText),
                    ...Array.from(tableEl.querySelectorAll('tbody tr')).map(tr =>
                        Array.from(tr.querySelectorAll('td')).map(td => td.innerText)
                    )
                ];
                const ws = XLSX.utils.aoa_to_sheet(ws_data);
                XLSX.utils.book_append_sheet(wb, ws, "Sheet1");
                XLSX.writeFile(wb, "table.xlsx");
            },
            "Download Excel"
        );

        // Append all buttons to toolbar
        [csvBtn, jsonBtn, pdfBtn, printBtn, excelBtn].forEach(btn => toolbar.appendChild(btn));

        // Insert toolbar above table
        tableEl.parentNode.insertBefore(toolbar, tableEl);
    }
}

function csvCallback() {
    const rows = Array.from(tableEl.querySelectorAll("tr"))
        .map(row => Array.from(row.querySelectorAll("th, td")).map(cell => cell.innerText));

    const csv = Papa.unparse(rows); // Generate CSV
    const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
    const a = document.createElement("a");
    a.href = URL.createObjectURL(blob);
    a.download = "table.csv";
    a.click();
}

function pdfCallback() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    const headers = Array.from(tableEl.querySelectorAll('thead th')).map(th => th.innerText);
    const rows = Array.from(tableEl.querySelectorAll('tbody tr')).map(tr =>
        Array.from(tr.querySelectorAll('td')).map(td => td.innerText)
    );

    doc.autoTable({
        head: [headers],
        body: rows,
        startY: 20,
        styles: { fontSize: 10 },
        headStyles: { fillColor: [37, 99, 235], textColor: 255 }
    });

    doc.save('table.pdf');
}
