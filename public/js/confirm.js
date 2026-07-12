let confirmAction = null;


function openConfirm(options)
{
    document
        .getElementById('confirmTitle')
        .innerText = options.title ?? 'Konfirmasi';


    document
        .getElementById('confirmMessage')
        .innerText = options.message ?? 'Apakah Anda yakin?';


    confirmAction = options.action;


    document
        .getElementById('confirmModal')
        .classList.add('show');
}


function closeConfirm()
{
    document
        .getElementById('confirmModal')
        .classList.remove('show');


    confirmAction = null;
}


document
    .getElementById('confirmButton')
    .addEventListener('click', function()
{
    if (confirmAction)
    {
        confirmAction();
    }

    closeConfirm();
});
