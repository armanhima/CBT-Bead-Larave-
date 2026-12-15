async function postStudentData(url, data) {
    const headers = {
        Accept: 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    };
    let body = data;
    if (!(data instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
        body = JSON.stringify(data);
    }

    const response = await fetch(url, { method: 'POST', headers, body });
    if (response.ok || response.status === 422) return response.json();
    throw Object.assign(new Error('HTTP ' + response.status), { status: response.status });
}
