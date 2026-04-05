document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('tableSearch');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const filter = this.value.toLowerCase();
            const tables = document.querySelectorAll('table');

            tables.forEach(table => {
                const trs = table.getElementsByTagName('tr');


                for (let i = 1; i < trs.length; i++) {
                    const tr = trs[i];

                    if (tr.children.length === 1 && tr.children[0].colSpan > 1) {
                        continue;
                    }

                    let rowContent = tr.textContent.toLowerCase();
                    if (rowContent.indexOf(filter) > -1) {
                        tr.style.display = '';
                    } else {
                        tr.style.display = 'none';
                    }
                }
            });
        });
    }
});
