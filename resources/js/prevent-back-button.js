export default function preventBackButton() {
    history.pushState(null, null, location.href);
    window.onpopstate = function () {
        history.pushState(null, null, location.href);
        alert('Back button is disabled on this page.');
        window.location.href = '/my-test';
    };
}
