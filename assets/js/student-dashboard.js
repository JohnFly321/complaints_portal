(() => {
    const rowsContainer = document.getElementById('complaint-rows');
    if (!rowsContainer) return;

    const searchInput = document.getElementById('complaint-search');
    const categoryFilter = document.getElementById('category-filter');
    const statusFilter = document.getElementById('status-filter');
    const tableWrap = document.querySelector('.complaint-table-wrap');
    const emptyGuide = document.getElementById('empty-guide');
    const noResults = document.getElementById('no-results');
    const demoDisclaimer = document.getElementById('demo-disclaimer');
    const detailDialog = document.getElementById('ticket-detail-dialog');
    const statCards = Array.from(document.querySelectorAll('[data-status-filter]'));
    const demoButtons = Array.from(document.querySelectorAll('[data-demo-toggle]'));
    let activeCardFilter = 'all';
    let demoVisible = false;
    let demoRowsAdded = false;

    const demoTickets = [
        {
            ticket: 'CMP-2026-014',
            category: 'Facilities',
            subject: 'Unstable Wi-Fi in the north library',
            description: 'The campus network repeatedly disconnects on the second floor of the north library, especially during afternoon study hours.',
            priority: 'High',
            status: 'In Progress',
            date: '2026-11-24 09:20:00',
            timeline: [
                ['Complaint submitted', '2026-11-24 09:20:00', 'Your report was received and assigned ticket CMP-2026-014.'],
                ['Routed to IT Services', '2026-11-24 11:05:00', 'The network issue was forwarded to the campus IT team.'],
                ['Investigation underway', '2026-11-26 14:30:00', 'A technician is checking the access point coverage on the second floor.']
            ]
        },
        {
            ticket: 'CMP-2026-013',
            category: 'Finance',
            subject: 'Duplicate charge on semester fees',
            description: 'My student account appears to show the same laboratory fee twice. Could the finance team review the latest statement?',
            priority: 'Medium',
            status: 'Pending',
            date: '2026-11-21 13:45:00',
            timeline: [
                ['Complaint submitted', '2026-11-21 13:45:00', 'Your report was received and assigned ticket CMP-2026-013.'],
                ['Awaiting review', '2026-11-21 13:45:00', 'The finance team will review the account entry.']
            ]
        },
        {
            ticket: 'CMP-2026-012',
            category: 'Academics',
            subject: 'Clashing final examination times',
            description: 'Two of my registered courses are listed at the same time on the published final examination timetable.',
            priority: 'High',
            status: 'Under Review',
            date: '2026-11-18 08:10:00',
            timeline: [
                ['Complaint submitted', '2026-11-18 08:10:00', 'Your report was received and assigned ticket CMP-2026-012.'],
                ['Under academic review', '2026-11-19 10:15:00', 'The department is checking the timetable against course registrations.']
            ]
        },
        {
            ticket: 'CMP-2026-011',
            category: 'Facilities',
            subject: 'Water leak near the science lab entrance',
            description: 'There is a small leak in the corridor outside the science laboratory. The floor becomes slippery after heavy rain.',
            priority: 'Low',
            status: 'Resolved',
            date: '2026-11-12 16:35:00',
            timeline: [
                ['Complaint submitted', '2026-11-12 16:35:00', 'Your report was received and assigned ticket CMP-2026-011.'],
                ['Facilities team notified', '2026-11-13 08:25:00', 'A maintenance request was opened for the corridor.'],
                ['Repair completed', '2026-11-14 12:00:00', 'The leak was repaired and the floor was inspected.']
            ]
        }
    ];

    const getRows = () => Array.from(rowsContainer.querySelectorAll('tr[data-ticket]'));
    const isProgress = (status) => ['Under Review', 'In Progress'].includes(status);
    const matchesCardFilter = (status) => {
        if (activeCardFilter === 'all') return true;
        if (activeCardFilter === 'progress') return isProgress(status);
        if (activeCardFilter === 'resolved') return status === 'Resolved';
        return status === 'Pending';
    };

    function updateStats() {
        const rows = getRows().filter((row) => !row.dataset.demo || demoVisible);
        const counts = {
            all: rows.length,
            pending: rows.filter((row) => row.dataset.status === 'Pending').length,
            progress: rows.filter((row) => isProgress(row.dataset.status)).length,
            resolved: rows.filter((row) => row.dataset.status === 'Resolved').length
        };

        Object.entries(counts).forEach(([key, count]) => {
            const counter = document.querySelector(`[data-stat-count="${key}"]`);
            if (counter) counter.textContent = String(count);
        });
    }

    function updateDemoButtons() {
        demoButtons.forEach((button) => {
            const label = button.querySelector('span');
            if (label) {
                label.textContent = demoVisible ? 'Hide sample tickets' : 'View sample tickets';
            } else {
                button.textContent = demoVisible ? 'Hide sample tickets' : 'Explore sample tickets';
            }
        });
    }

    function updateFilters() {
        const rows = getRows();
        const activeRows = rows.filter((row) => !row.dataset.demo || demoVisible);
        const query = searchInput.value.trim().toLocaleLowerCase();
        const category = categoryFilter.value;
        const status = statusFilter.value;
        let visibleCount = 0;

        rows.forEach((row) => {
            if (row.dataset.demo && !demoVisible) {
                row.hidden = true;
                return;
            }
            const matchesSearch = `${row.dataset.ticket} ${row.dataset.subject} ${row.dataset.category}`.toLocaleLowerCase().includes(query);
            const matchesCategory = !category || row.dataset.category === category;
            const matchesStatus = (!status || row.dataset.status === status) && matchesCardFilter(row.dataset.status);
            const visible = matchesSearch && matchesCategory && matchesStatus;
            row.hidden = !visible;
            if (visible) visibleCount += 1;
        });

        tableWrap.hidden = activeRows.length === 0;
        emptyGuide.hidden = rows.some((row) => !row.dataset.demo) || demoVisible;
        noResults.hidden = activeRows.length === 0 || visibleCount > 0;
        demoDisclaimer.hidden = !demoVisible;
        statCards.forEach((card) => {
            card.setAttribute('aria-pressed', String(card.dataset.statusFilter === activeCardFilter));
        });
    }

    function addDemoRows() {
        if (demoRowsAdded) return;
        demoTickets.forEach((ticket) => {
            const row = document.createElement('tr');
            row.className = 'complaint-row';
            row.dataset.ticket = ticket.ticket;
            row.dataset.category = ticket.category;
            row.dataset.subject = ticket.subject;
            row.dataset.description = ticket.description;
            row.dataset.priority = ticket.priority;
            row.dataset.status = ticket.status;
            row.dataset.date = ticket.date;
            row.dataset.updated = ticket.timeline[ticket.timeline.length - 1][1];
            row.dataset.demo = 'true';
            row.dataset.timeline = JSON.stringify(ticket.timeline);

            const cells = [
                createCell('ticket-id', ticket.ticket),
                createCell('', ticket.category),
                createCell('complaint-subject', ticket.subject),
                createPriorityCell(ticket.priority),
                createCell('text-secondary', formatDate(ticket.date)),
                createStatusCell(ticket.status),
                createDetailsCell()
            ];
            cells.forEach((cell) => row.appendChild(cell));
            rowsContainer.appendChild(row);
        });
        demoRowsAdded = true;
    }

    function createCell(className, text) {
        const cell = document.createElement('td');
        if (className) cell.className = className;
        cell.textContent = text;
        return cell;
    }

    function createPriorityCell(priority) {
        const cell = document.createElement('td');
        const label = document.createElement('span');
        label.className = `priority-label priority-${priority.toLowerCase()}`;
        label.textContent = priority;
        cell.appendChild(label);
        return cell;
    }

    function createStatusCell(status) {
        const cell = document.createElement('td');
        const badge = document.createElement('span');
        const icon = document.createElement('i');
        const statusClass = status === 'Pending' ? 'pending' : status === 'Resolved' ? 'resolved' : isProgress(status) ? 'progress' : 'closed';
        const iconName = status === 'Pending' ? 'bi-hourglass-split' : status === 'Resolved' ? 'bi-check2-circle' : isProgress(status) ? 'bi-arrow-repeat' : 'bi-check2';
        badge.className = `status-badge status-${statusClass}`;
        icon.className = `bi ${iconName}`;
        icon.setAttribute('aria-hidden', 'true');
        badge.append(icon, document.createTextNode(status));
        cell.appendChild(badge);
        return cell;
    }

    function createDetailsCell() {
        const cell = document.createElement('td');
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-link btn-sm ticket-detail-trigger';
        button.textContent = 'View timeline';
        cell.appendChild(button);
        return cell;
    }

    function formatDate(value) {
        return new Date(value.replace(' ', 'T')).toLocaleDateString(undefined, {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    function appendMeta(text) {
        const item = document.createElement('span');
        item.textContent = text;
        document.getElementById('ticket-detail-meta').appendChild(item);
    }

    function showTicketDetails(row) {
        let timeline;
        if (row.dataset.timeline) {
            const entries = JSON.parse(row.dataset.timeline);
            timeline = entries.length && Array.isArray(entries[0])
                ? entries
                : entries.map((entry) => {
                    let title = 'Activity update';
                    if (entry.action_type === 'reply') {
                        title = entry.role === 'admin' ? 'Admin response' : entry.role === 'staff' ? 'Staff response' : 'Your response';
                    } else if (entry.action_type === 'status_change') {
                        title = 'Status updated';
                    } else if (entry.action_type === 'routed') {
                        title = 'Routed for review';
                    } else if (entry.action_type === 'created') {
                        title = 'Complaint submitted';
                    }
                    return [title, entry.created_at, entry.message];
                });
        } else {
            timeline = [
                ['Complaint submitted', row.dataset.date, 'Your complaint was received.'],
                ['Current status: ' + row.dataset.status, row.dataset.updated, 'The latest update is reflected in your complaint status.']
            ];
        }
        document.getElementById('ticket-detail-number').textContent = row.dataset.ticket;
        document.getElementById('ticket-detail-title').textContent = row.dataset.subject;
        document.getElementById('ticket-detail-description').textContent = row.dataset.description;

        const evidence = document.getElementById('ticket-detail-evidence');
        evidence.replaceChildren();
        evidence.hidden = !row.dataset.evidenceUrl;
        if (row.dataset.evidenceUrl) {
            const link = document.createElement('a');
            const icon = document.createElement('i');
            link.href = row.dataset.evidenceUrl;
            link.target = '_blank';
            link.rel = 'noopener';
            link.className = 'btn btn-outline-primary btn-sm';
            icon.className = 'bi bi-paperclip me-1';
            icon.setAttribute('aria-hidden', 'true');
            link.append(icon, document.createTextNode('View attached evidence'));
            evidence.appendChild(link);
        }

        const meta = document.getElementById('ticket-detail-meta');
        const timelineList = document.getElementById('ticket-detail-timeline');
        meta.replaceChildren();
        timelineList.replaceChildren();
        appendMeta(row.dataset.category);
        appendMeta(`${row.dataset.priority} priority`);
        appendMeta(row.dataset.status);

        timeline.forEach(([title, date, detail]) => {
            const item = document.createElement('li');
            const heading = document.createElement('strong');
            const time = document.createElement('time');
            const description = document.createElement('p');
            heading.textContent = title;
            time.dateTime = date.replace(' ', 'T');
            time.textContent = new Date(time.dateTime).toLocaleString(undefined, {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: 'numeric',
                minute: '2-digit'
            });
            description.textContent = detail;
            item.append(heading, time, description);
            timelineList.appendChild(item);
        });
        detailDialog.showModal();
    }

    demoButtons.forEach((button) => {
        button.addEventListener('click', () => {
            if (!demoVisible) addDemoRows();
            demoVisible = !demoVisible;
            updateDemoButtons();
            updateStats();
            updateFilters();
        });
    });

    statCards.forEach((card) => {
        card.addEventListener('click', () => {
            activeCardFilter = card.dataset.statusFilter;
            statusFilter.value = '';
            updateFilters();
        });
    });

    searchInput.addEventListener('input', updateFilters);
    categoryFilter.addEventListener('change', updateFilters);
    statusFilter.addEventListener('change', () => {
        activeCardFilter = 'all';
        updateFilters();
    });

    rowsContainer.addEventListener('click', (event) => {
        const button = event.target.closest('.ticket-detail-trigger');
        if (!button) return;
        showTicketDetails(button.closest('tr'));
    });

    document.getElementById('close-ticket-detail').addEventListener('click', () => detailDialog.close());
    detailDialog.addEventListener('click', (event) => {
        if (event.target === detailDialog) detailDialog.close();
    });

    updateDemoButtons();
    updateStats();
    updateFilters();
})();
