<script src="<?= view($snapURL) ?>" data-client-key="<?= view($clientKey) ?>"></script>
<script>
    var payButton = document.getElementById('pay-button');

    payButton.addEventListener('click', function() {
        snap.pay('<?= $SnapToken ?>');
    });
</script>