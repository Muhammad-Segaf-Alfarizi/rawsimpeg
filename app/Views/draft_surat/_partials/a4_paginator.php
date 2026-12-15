<style>
    .a4-paper {
        height: 297mm;
        min-height: 297mm;
        position: relative;
        overflow: hidden;
    }
    .a4-paper.a4-paper-oversize {
        height: auto;
        overflow: visible;
    }
    .a4-page-body {
        width: 100%;
        margin: 0;
        padding: 0;
    }
    .a4-table-borderless {
        table-layout: fixed;
    }
    .a4-paper .a4-page-badge {
        position: absolute;
        right: 10mm;
        bottom: 5mm;
        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 8.5pt !important;
        line-height: 1 !important;
        color: #94a3b8 !important;
        pointer-events: none;
        user-select: none;
    }
</style>

<script>
(function () {
    let mgSeq = 0;

    function updatePageBadges(containerEl) {
        const papers = Array.from(containerEl.querySelectorAll('.a4-paper'));
        const total = papers.length;
        papers.forEach((paper, idx) => {
            const old = paper.querySelector(':scope > .a4-page-badge') || paper.querySelector('.a4-page-badge');
            if (old) old.remove();
            const badge = document.createElement('span');
            badge.className = 'a4-page-badge';
            badge.textContent = `Hal. ${idx + 1} / ${total}`;
            paper.appendChild(badge);
        });
        const topBadge = document.getElementById('badgePageCount');
        if (topBadge) {
            topBadge.textContent = `${total} Halaman`;
        }
    }

    function bindPendingImageRelayout(containerEl, onImageLoad) {
        if (typeof onImageLoad !== 'function') return;
        const imgs = Array.from(containerEl.querySelectorAll('img'));
        let scheduled = false;
        const trigger = () => {
            if (scheduled) return;
            scheduled = true;
            requestAnimationFrame(() => {
                scheduled = false;
                onImageLoad();
            });
        };
        imgs.forEach(img => {
            if (img.complete === false) {
                img.addEventListener('load', trigger, { once: true });
            }
        });
    }

    function unrollTableRowspans(tbody) {
        if (!tbody || !tbody.querySelector('[rowspan]')) return false;
        const rows = Array.from(tbody.rows);
        const active = [];
        for (let r = 0; r < rows.length; r++) {
            const tr = rows[r];
            const origCells = Array.from(tr.cells);
            let origIdx = 0;
            let col = 0;
            while (origIdx < origCells.length || (active[col] && active[col].remaining > 0)) {
                if (active[col] && active[col].remaining > 0) {
                    const clone = active[col].template.cloneNode(true);
                    clone.removeAttribute('rowspan');
                    clone.dataset.mg = active[col].groupId;
                    const refNode = tr.cells[col] || null;
                    tr.insertBefore(clone, refNode);
                    active[col].remaining--;
                    const spanC = clone.colSpan || 1;
                    if (active[col].remaining === 0) active[col] = null;
                    col += spanC;
                } else {
                    const cell = origCells[origIdx++];
                    if (!cell) break;
                    const rs = cell.rowSpan || 1;
                    const cs = cell.colSpan || 1;
                    if (rs > 1) {
                        const gid = 'mg_' + (++mgSeq);
                        cell.removeAttribute('rowspan');
                        cell.dataset.mg = gid;
                        active[col] = {
                            remaining: rs - 1,
                            template: cell.cloneNode(true),
                            groupId: gid
                        };
                    }
                    col += cs;
                }
            }
        }
        return true;
    }

    function reapplyTableRowspans(tbody) {
        if (!tbody || !tbody.querySelector('[data-mg]')) return;
        const rows = Array.from(tbody.rows);
        if (rows.length < 2) return;
        const colCount = rows[0].cells.length;
        for (let c = colCount - 1; c >= 0; c--) {
            let anchor = null;
            let anchorMg = '';
            let span = 1;
            for (let r = 0; r < rows.length; r++) {
                const cell = rows[r].cells[c];
                const mg = cell ? (cell.dataset.mg || '') : '';
                if (mg && mg === anchorMg && anchor) {
                    span++;
                    anchor.rowSpan = span;
                    cell.remove();
                } else {
                    anchor = cell || null;
                    anchorMg = mg;
                    span = 1;
                }
            }
        }
    }

    function createTableShell(srcTable) {
        const tbl = srcTable.cloneNode(false);
        const colgroup = srcTable.querySelector('colgroup');
        if (colgroup) tbl.appendChild(colgroup.cloneNode(true));
        const thead = srcTable.querySelector('thead');
        if (thead) tbl.appendChild(thead.cloneNode(true));
        const tbody = document.createElement('tbody');
        tbl.appendChild(tbody);
        return { tbl, tbody };
    }

    function pullTrailingKeepNext(curBody, nextBody) {
        while (curBody.children.length > 1) {
            const last = curBody.lastElementChild;
            if (!last || last.dataset.keepNext !== '1') break;
            nextBody.insertBefore(last, nextBody.firstChild);
        }
    }

    function splitSheetIntoPages(containerEl, sourcePaper, maxContentH) {
        const sourceBody = document.createElement('div');
        sourceBody.className = 'a4-page-body';
        while (sourcePaper.firstChild) {
            sourceBody.appendChild(sourcePaper.firstChild);
        }
        sourcePaper.appendChild(sourceBody);

        // Jalur cepat: bila seluruh isi sudah muat dalam 1 halaman A4
        if (sourceBody.offsetHeight <= maxContentH) {
            return;
        }

        const blocks = Array.from(sourceBody.children);
        const startNewPage = () => {
            const paper = document.createElement('div');
            paper.className = sourcePaper.className;
            paper.style.cssText = sourcePaper.style.cssText;
            const body = document.createElement('div');
            body.className = 'a4-page-body';
            paper.appendChild(body);
            containerEl.insertBefore(paper, sourcePaper);
            return { paper, body };
        };

        let curPage = startNewPage();

        for (let bIdx = 0; bIdx < blocks.length; bIdx++) {
            const block = blocks[bIdx];

            if (block.tagName !== 'TABLE') {
                curPage.body.appendChild(block);
                if (curPage.body.offsetHeight > maxContentH && curPage.body.children.length > 1) {
                    curPage.body.removeChild(block);
                    const nextPage = startNewPage();
                    pullTrailingKeepNext(curPage.body, nextPage.body);
                    nextPage.body.appendChild(block);
                    curPage = nextPage;
                }
                if (curPage.body.offsetHeight > maxContentH && curPage.body.children.length === 1) {
                    curPage.paper.classList.add('a4-paper-oversize');
                }
                continue;
            }

            // Blok TABLE: coba tempatkan utuh terlebih dahulu
            curPage.body.appendChild(block);
            if (curPage.body.offsetHeight <= maxContentH) {
                continue;
            }

            // Tabel meluap -> pecah baris demi baris (<tr>)
            curPage.body.removeChild(block);
            const srcTbody = block.tBodies && block.tBodies[0] ? block.tBodies[0] : block.querySelector('tbody');
            if (!srcTbody) {
                if (curPage.body.children.length > 0) {
                    const nextPage = startNewPage();
                    pullTrailingKeepNext(curPage.body, nextPage.body);
                    curPage = nextPage;
                }
                curPage.body.appendChild(block);
                if (curPage.body.offsetHeight > maxContentH && curPage.body.children.length === 1) {
                    curPage.paper.classList.add('a4-paper-oversize');
                }
                continue;
            }

            unrollTableRowspans(srcTbody);
            const rows = Array.from(srcTbody.rows);
            if (rows.length === 0) continue;

            let shell = createTableShell(block);
            shell.tbody.appendChild(rows[0]);
            curPage.body.appendChild(shell.tbl);

            if (curPage.body.offsetHeight > maxContentH && curPage.body.children.length > 1) {
                curPage.body.removeChild(shell.tbl);
                const nextPage = startNewPage();
                pullTrailingKeepNext(curPage.body, nextPage.body);
                nextPage.body.appendChild(shell.tbl);
                curPage = nextPage;
            }
            if (curPage.body.offsetHeight > maxContentH && curPage.body.children.length === 1 && shell.tbody.rows.length === 1) {
                curPage.paper.classList.add('a4-paper-oversize');
            }

            for (let rIdx = 1; rIdx < rows.length; rIdx++) {
                const row = rows[rIdx];
                shell.tbody.appendChild(row);
                if (curPage.body.offsetHeight > maxContentH && shell.tbody.rows.length > 1) {
                    shell.tbody.removeChild(row);
                    reapplyTableRowspans(shell.tbody);
                    shell.tbl.style.marginBottom = '0';

                    curPage = startNewPage();
                    shell = createTableShell(block);
                    shell.tbody.appendChild(row);
                    curPage.body.appendChild(shell.tbl);

                    if (curPage.body.offsetHeight > maxContentH && shell.tbody.rows.length === 1) {
                        curPage.paper.classList.add('a4-paper-oversize');
                    }
                }
            }

            reapplyTableRowspans(shell.tbody);
        }

        sourcePaper.remove();
    }

    window.paginateA4Preview = function (containerEl, opts) {
        if (!containerEl) return;
        const sheets = Array.from(containerEl.querySelectorAll('.a4-paper'));
        if (!sheets.length) {
            const topBadge = document.getElementById('badgePageCount');
            if (topBadge) topBadge.textContent = '0 Halaman';
            return;
        }

        bindPendingImageRelayout(containerEl, opts && opts.onImageLoad);

        const sample = sheets[0];
        const paperH = sample.clientHeight;
        const cs = (typeof window.getComputedStyle === 'function') ? window.getComputedStyle(sample) : null;
        if (!paperH || !cs) {
            updatePageBadges(containerEl);
            return;
        }

        const padTop = parseFloat(cs.paddingTop) || 0;
        const padBottom = parseFloat(cs.paddingBottom) || 0;
        const maxContentH = Math.floor(paperH - padTop - padBottom);
        if (maxContentH <= 40) {
            updatePageBadges(containerEl);
            return;
        }

        sheets.forEach(sheet => splitSheetIntoPages(containerEl, sheet, maxContentH));
        updatePageBadges(containerEl);
    };
})();
</script>
