<?php require 'views/header.php'; ?>

        <div class="box">
            <h2>Active Orders Queue</h2>
            <table border="1" class="data-table">
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Table No</th>
                        <th>Ordered Items &amp; Qty</th>
                        <th>Total (BDT)</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="queueBody">
                <?php foreach ($queue as $order): ?>
                    <tr>
                        <td><?= e($order['customer_name']) ?></td>
                        <td><?= e($order['table_no']) ?></td>
                        <td><?= e($order['items']) ?></td>
                        <td><?= e($order['total']) ?> BDT</td>
                        <td><?= e($order['order_type']) ?></td>
                        <td style="<?= $order['status'] === 'Served' ? 'color:green; font-weight:bold;' : '' ?>"><?= e($order['status']) ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= e($order['id']) ?>">
                                <button type="submit" formaction="index.php?action=serve">Serve</button>
                                <button type="submit" formaction="index.php?action=remove">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <p id="queueNote" style="color:#555555; font-size:0.9em;"></p>
        </div>

<script>
// Keeps the queue table in sync with the database, without reloading the
// page: every few seconds it re-reads the same JSON the API gives out
// (?action=api_orders) and rebuilds the table body. If JavaScript is off,
// the page above still works exactly as before (plain forms, full reload).
(function () {
    var csrfToken = <?= json_encode(csrf_token()) ?>;
    var body = document.getElementById('queueBody');
    var note = document.getElementById('queueNote');
    var POLL_MS = 4000;
    var busy = false; // true while a Serve/Delete request is in flight

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function rowHtml(order) {
        var statusStyle = order.status === 'Served' ? 'color:green; font-weight:bold;' : '';
        return '<tr>' +
            '<td>' + escapeHtml(order.customer_name) + '</td>' +
            '<td>' + escapeHtml(order.table_no) + '</td>' +
            '<td>' + escapeHtml(order.items) + '</td>' +
            '<td>' + escapeHtml(order.total) + ' BDT</td>' +
            '<td>' + escapeHtml(order.order_type) + '</td>' +
            '<td style="' + statusStyle + '">' + escapeHtml(order.status) + '</td>' +
            '<td>' +
                '<form method="POST" style="display:inline;" class="queue-action-form">' +
                    '<input type="hidden" name="csrf_token" value="' + escapeHtml(csrfToken) + '">' +
                    '<input type="hidden" name="id" value="' + escapeHtml(order.id) + '">' +
                    '<button type="submit" formaction="index.php?action=serve">Serve</button>' +
                    '<button type="submit" formaction="index.php?action=remove">Delete</button>' +
                '</form>' +
            '</td>' +
        '</tr>';
    }

    function render(queue) {
        body.innerHTML = queue.length ? queue.map(rowHtml).join('') : '';
    }

    function refresh() {
        if (busy) return; // don't clobber the table mid-click
        fetch('index.php?action=api_orders', { credentials: 'same-origin' })
            .then(function (res) { return res.ok ? res.json() : Promise.reject(res.status); })
            .then(function (queue) {
                render(queue);
                note.textContent = '';
            })
            .catch(function () {
                note.textContent = 'Live update paused (connection problem) - reload the page if this stays.';
            });
    }

    // Serve/Delete: intercept the button click, send it in the background,
    // then refresh the table immediately instead of waiting for the next poll.
    body.addEventListener('click', function (event) {
        var button = event.target.closest('button[formaction]');
        if (!button) return;
        event.preventDefault();

        var form = button.closest('form');
        var data = new FormData(form);
        busy = true;

        fetch(button.getAttribute('formaction'), {
            method: 'POST',
            credentials: 'same-origin',
            body: data,
        })
            .then(function (res) {
                if (!res.ok) return Promise.reject(res.status);
                busy = false;
                refresh();
            })
            .catch(function () {
                busy = false;
                note.textContent = 'That action failed to save - reload the page and try again.';
            });
    });

    setInterval(refresh, POLL_MS);
    refresh(); // sync immediately on load, don't wait for the first interval
})();
</script>

<?php require 'views/footer.php'; ?>
