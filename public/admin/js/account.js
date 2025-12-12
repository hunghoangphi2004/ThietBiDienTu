//Change Status
const buttonChangeStatus = document.querySelectorAll('[button-change-status]');
if(buttonChangeStatus.length > 0) {
    const formChangeStatus = document.querySelector('#formChangeStatus');
    const path = formChangeStatus.getAttribute("data-path");
    buttonChangeStatus.forEach(button => {
        button.addEventListener('click', () => {
            const statusCurrent = button.getAttribute("data-status");
            const id = button.getAttribute("data-id");

            let statusChange = statusCurrent === "active" ? "inactive": "active"

            const action = path + `/${statusChange}/${id}`;
            console.log(action)
            formChangeStatus.setAttribute("action", action);
            formChangeStatus.submit();
        })
    })
}