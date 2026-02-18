let STORAGE_KEYS = {
    ACTIVE_MENU: 'active_menu',
    ACTIVE_SUB_MENU: 'active_sub_menu',
    JUST_LOGGED_IN: 'justLoggedIn'
}
let logout = document.querySelector(".logout")
logout.addEventListener("click" , () => {
    localStorage.removeItem('active_sub_menu')
    localStorage.removeItem('active_menu')
})

// * ==== DESACTIVATE PREVIOUS MENU ====== *//
let desactivatePreviousMenu = () => {
    let previousActive = document.querySelector(".sub_menu.active");
    if (previousActive) {
        previousActive.classList.remove("active");
        let oldSvg = previousActive.querySelector(".show_drop svg path");
        if (oldSvg) {
            oldSvg.setAttribute("d", "M3 13h8v8h2v-8h8v-2h-8V3h-2v8H3z"); // +
        }

        let oldNext = previousActive.nextElementSibling;
        if (oldNext?.classList.contains("sub_menu_wrapper")) {
            oldNext.style.display = "none";
        }
    }
}

// * ==== ACTIVATE MENU ====== *//
let activateMenu = (menuElement) => {
    if (!menuElement) return
    menuElement.classList.add("active");

    let newSvg = menuElement.querySelector(".show_drop svg path");
    if (newSvg) {
        newSvg.setAttribute("d", "M3 11h18v2H3z"); // -
    }

    let next = menuElement.nextElementSibling;
    if (next?.classList.contains("sub_menu_wrapper")) {
        next.style.display = "block";
    }
}

// * ======== RESTORE ACTIVATE MENU ======= * //
let restoreActiveMenu = () => {
    let activeMenu = localStorage.getItem(STORAGE_KEYS.ACTIVE_MENU)
    if (!activeMenu) return;
    const savedItem = document.querySelector(`.sub_menu[data-id="${activeMenu}"]`)
    activateMenu(savedItem)
}

// * ======== RESTORE ACTIVATE SUB MENU ======= * //
let restoreActiveSubMenu = () => {
    let dataId = localStorage.getItem(STORAGE_KEYS.ACTIVE_SUB_MENU)
    if (!dataId) return;

    const wrapper = document.querySelector(".sub_menu.active + .sub_menu_wrapper")
    const items = wrapper?.querySelectorAll(".sub_menu_items .link_to_page")
    const item = items?.[+dataId - 1]

    if (item) {
        item.classList.add("circle")
    }
}



// * ======== AUTO ACTIVATE MENU FROM PATH ======= * //

const handleSubMenuActivationFromPath = (id, page1, page2, page3, menuKey, currentPage) => {
    let sub_menu = document.querySelector(`#${id} div[data-id='${id}']`);
    activateMenu(sub_menu);

    let next = sub_menu.nextElementSibling;
    next.querySelector(".link_to_page.circle")?.classList.remove("circle");
    localStorage.setItem(STORAGE_KEYS.ACTIVE_MENU, menuKey);

    if (currentPage === page1) {
        next.querySelector(".link_to_page[data-id='1']").classList.add("circle");
        localStorage.setItem(STORAGE_KEYS.ACTIVE_SUB_MENU, '1');
    } else if (currentPage === page2) {
        next.querySelector(".link_to_page[data-id='2']").classList.add("circle");
        localStorage.setItem(STORAGE_KEYS.ACTIVE_SUB_MENU, '2');
    } else if (page3 && currentPage === page3) {
        next.querySelector(".link_to_page[data-id='3']").classList.add("circle");
        localStorage.setItem(STORAGE_KEYS.ACTIVE_SUB_MENU, '3');
    }

};


let autoActivateMenuFromPath = () => {
    desactivatePreviousMenu()
    const urlParams = new URLSearchParams(window.location.search);
    let currentPage = urlParams.get("action").trim()
    if (currentPage === 'dashboard') {
        let sub_menu = document.querySelector("#dashboard div[data-id='dashboard']")
        sub_menu.classList.add("active")
        localStorage.setItem(STORAGE_KEYS.ACTIVE_MENU, 'dashboard')
    }
    if (currentPage === 'addstudent' || currentPage === 'allstudents') {
        handleSubMenuActivationFromPath('student', 'addstudent', 'allstudents',null , 'student', currentPage)
    }
    if (currentPage === 'addteacher' || currentPage === 'allteachers') {
        handleSubMenuActivationFromPath('teacher', 'addteacher', 'allteachers', null, 'teacher', currentPage)
    }
    if (currentPage === 'addclass' || currentPage === 'allclasses') {
        handleSubMenuActivationFromPath('class', 'addclass', 'allclasses', null, 'class', currentPage)
    }
    if (currentPage === 'addsubject' || currentPage === 'allsubjects' || currentPage === 'assignsubject') {
        handleSubMenuActivationFromPath('subjects', 'addsubject', 'allsubjects', 'assignsubject', 'subjects', currentPage)
    }
    if (currentPage === 'schoolsettings' || currentPage === 'adminsettings') {
        handleSubMenuActivationFromPath('settings', 'schoolsettings', 'adminsettings', null, 'settings', currentPage)
    }
}


// * ====== ADD ACTIVE CLASS TO CURRENT ELEMENT  ======

let sub_menu = document.querySelectorAll(".sub_menu");

sub_menu.forEach(item => {
    item.addEventListener("click", () => {

        console.log(item);

        desactivatePreviousMenu();
        activateMenu(item)

        const dataId = item.getAttribute("data-id")
        localStorage.setItem(STORAGE_KEYS.ACTIVE_MENU, dataId)
        if (dataId === 'dashboard') {
            localStorage.removeItem(STORAGE_KEYS.ACTIVE_SUB_MENU)
        }
    });
});


// * ======= ADD circle class to active sublink ========= * //
let links = document.querySelectorAll(".sub_menu_wrapper .link_to_page")

links.forEach(elem => {
    elem.addEventListener("click", () => {

        document.querySelector(".link_to_page.circle")?.classList.remove("circle")
        elem.classList.add("circle")


        localStorage.setItem(STORAGE_KEYS.ACTIVE_MENU, document.querySelector(".sub_menu.active").getAttribute("data-id"));

        localStorage.setItem(STORAGE_KEYS.ACTIVE_SUB_MENU, elem.getAttribute('data-id'))
    })

})


// * INITIALIZATION 

window.addEventListener("DOMContentLoaded", () => {
    // ? ======== AUTO ACTIVATE BASED ON URL PATH ========== //

    document.querySelector(".sub_menu.active")?.classList.remove("active")

    restoreActiveMenu()
    restoreActiveSubMenu()

    autoActivateMenuFromPath()

})

