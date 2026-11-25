
import Swal from 'sweetalert2';

document.addEventListener('DOMContentLoaded', () => {
        // Hanya berjalan pada halaman Klien Badan Hukum
    if (!document.getElementById('klien-badan-hukum-page')) {
        return;
    }

    // ==========================================
    // 01. FUNGSI UMUM DROPDOWN WILAYAH
    // ==========================================

    function resetDropdown(element, placeholder) {
        if (!element) return;

        element.innerHTML = '';
        element.add(new Option(placeholder, ''));
        element.disabled = true;
    }

    async function loadDropdown(
        element,
        url,
        placeholder,
        isCurrent = () => true
    ) {
        if (!element) return;

        resetDropdown(element, 'Memuat data...');

        try {
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const result = await response.json();

            if (!isCurrent()) return;

            const data = Array.isArray(result)
                ? result
                : (result.data ?? []);

            if (!Array.isArray(data)) {
                throw new Error('Format data wilayah tidak valid');
            }

            resetDropdown(element, placeholder);

            data.forEach(item => {
                element.add(
                    new Option(item.name, item.id)
                );
            });

            if (data.length > 0) {
                element.disabled = false;
            } else {
                resetDropdown(
                    element,
                    'Data wilayah tidak tersedia'
                );
            }

        } catch (error) {
            console.error('Gagal memuat wilayah:', error);

            if (isCurrent()) {
                resetDropdown(
                    element,
                    'Gagal memuat wilayah'
                );
            }
        }
    }

    // ==========================================
    // 02. WILAYAH KERJA AKTA PENDIRIAN
    // ==========================================

    const aktaPendirianProvince =
        document.getElementById(
            'akta_pendirian_province'
        );

    const aktaPendirianRegency =
        document.getElementById(
            'akta_pendirian_regency'
        );

    function pasangDropdownRegency(province, regency) {
        if (!province || !regency) return;

        province.addEventListener('change', () => {

            const provinceId = province.value;

            resetDropdown(
                regency,
                'Pilih Kabupaten/Kota'
            );

            if (!provinceId) return;

            loadDropdown(
                regency,
                `/wilayah/regencies/${encodeURIComponent(provinceId)}`,
                'Pilih Kabupaten/Kota',
                () => province.value === provinceId
            );
        });
    }

    pasangDropdownRegency(
        aktaPendirianProvince,
        aktaPendirianRegency
    );

    // ==========================================
    // 03. RIWAYAT AKTA PERUBAHAN DINAMIS
    // ==========================================

    const container = document.getElementById(
        'aktaPerubahanContainer'
    );

    const tombolTambah = document.getElementById(
        'btnTambahAktaPerubahan'
    );

    const template = document.getElementById(
        'templateAktaPerubahan'
    );

    if (container && tombolTambah && template) {

        let nextIndex = 0;

        // --------------------------------------
        // PERBARUI NOMOR URUT
        // --------------------------------------

        function perbaruiNomor() {

            container.querySelectorAll(
                '.akta-perubahan-item'
            ).forEach((item, index) => {

                const title = item.querySelector(
                    '.akta-perubahan-title'
                );

                if (title) {
                    title.textContent =
                        `Akta Perubahan ke-${index + 1}`;
                }
            });
        }

        // --------------------------------------
        // TAMBAH AKTA PERUBAHAN
        // --------------------------------------

        function tambahAkta() {

            const fragment =
                template.content.cloneNode(true);

            const item = fragment.querySelector(
                '.akta-perubahan-item'
            );

            if (!item) return;

            const index = nextIndex++;

            // Nama input array untuk Laravel
            item.querySelectorAll(
                '[data-field]'
            ).forEach(input => {

                const field = input.dataset.field;

                input.name =
                    `akta_perubahan[${index}][${field}]`;
            });

            // ----------------------------------
            // WILAYAH KERJA NOTARIS
            // ----------------------------------

            const province = item.querySelector(
                '.akta-province'
            );

            const regency = item.querySelector(
                '.akta-regency'
            );

            if (province && aktaPendirianProvince) {

                province.innerHTML =
                    aktaPendirianProvince.innerHTML;

                province.value = '';
            }

            pasangDropdownRegency(
                province,
                regency
            );

            // ----------------------------------
            // HAPUS AKTA PERUBAHAN
            // ----------------------------------

            const tombolHapus = item.querySelector(
                '.btn-hapus-akta'
            );

            if (tombolHapus) {

                tombolHapus.addEventListener(
                    'click',
                    async (event) => {

                        event.preventDefault();

                        const result = await Swal.fire({
                            title: 'Hapus Akta Perubahan?',
                            text: 'Akta Perubahan beserta data SK dan SP terkait akan dihapus dari formulir.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Ya, Hapus',
                            cancelButtonText: 'Batal',
                            confirmButtonColor: '#dc2626',
                            cancelButtonColor: '#64748b',
                            reverseButtons: true,
                            focusCancel: true
                        });

                        if (result.isConfirmed) {
                            item.remove();
                            perbaruiNomor();
                        }
                    }
                );
            }

            container.appendChild(item);

            perbaruiNomor();
        }

        tombolTambah.addEventListener(
            'click',
            (event) => {
                event.preventDefault();
                tambahAkta();
            }
        );
    }

    // ==========================================
    // 04. ALAMAT BADAN HUKUM
    // ==========================================

    const bhProvince =
        document.getElementById('bh_province');

    const bhRegency =
        document.getElementById('bh_regency');

    const bhDistrict =
        document.getElementById('bh_district');

    const bhVillage =
        document.getElementById('bh_village');

    if (
        bhProvince &&
        bhRegency &&
        bhDistrict &&
        bhVillage
    ) {

        // --------------------------------------
        // PROVINSI -> KABUPATEN/KOTA
        // --------------------------------------

        bhProvince.addEventListener(
            'change',
            () => {

                const provinceId = bhProvince.value;

                resetDropdown(
                    bhRegency,
                    'Pilih Kabupaten/Kota'
                );

                resetDropdown(
                    bhDistrict,
                    'Pilih Kecamatan'
                );

                resetDropdown(
                    bhVillage,
                    'Pilih Desa/Kelurahan'
                );

                if (!provinceId) return;

                loadDropdown(
                    bhRegency,
                    `/wilayah/regencies/${encodeURIComponent(provinceId)}`,
                    'Pilih Kabupaten/Kota',
                    () => bhProvince.value === provinceId
                );
            }
        );

        // --------------------------------------
        // KABUPATEN/KOTA -> KECAMATAN
        // --------------------------------------

        bhRegency.addEventListener(
            'change',
            () => {

                const regencyId = bhRegency.value;
                const provinceId = bhProvince.value;

                resetDropdown(
                    bhDistrict,
                    'Pilih Kecamatan'
                );

                resetDropdown(
                    bhVillage,
                    'Pilih Desa/Kelurahan'
                );

                if (!regencyId) return;

                loadDropdown(
                    bhDistrict,
                    `/wilayah/districts/${encodeURIComponent(regencyId)}`,
                    'Pilih Kecamatan',
                    () =>
                        bhRegency.value === regencyId &&
                        bhProvince.value === provinceId
                );
            }
        );

        // --------------------------------------
        // KECAMATAN -> DESA/KELURAHAN
        // --------------------------------------

        bhDistrict.addEventListener(
            'change',
            () => {

                const districtId = bhDistrict.value;
                const regencyId = bhRegency.value;

                resetDropdown(
                    bhVillage,
                    'Pilih Desa/Kelurahan'
                );

                if (!districtId) return;

                loadDropdown(
                    bhVillage,
                    `/wilayah/villages/${encodeURIComponent(districtId)}`,
                    'Pilih Desa/Kelurahan',
                    () =>
                        bhDistrict.value === districtId &&
                        bhRegency.value === regencyId
                );
            }
        );
    }

    // ==========================================
    // 05. CONTACT PERSON BADAN HUKUM
    // ==========================================

    const contactContainer = document.getElementById(
        'contactPersonContainer'
    );

    const btnTambahContact = document.getElementById(
        'btnTambahContactPerson'
    );

    const contactTemplate = document.getElementById(
        'templateContactPerson'
    );

    if (
        contactContainer &&
        btnTambahContact &&
        contactTemplate
    ) {

        let contactIndex = 0;

        // --------------------------------------
        // PERBARUI NOMOR CONTACT PERSON
        // --------------------------------------

        function perbaruiNomorContact() {

            contactContainer.querySelectorAll(
                '.contact-person-item'
            ).forEach((item, index) => {

                const title = item.querySelector(
                    '.contact-person-title'
                );

                if (title) {
                    title.textContent =
                        `Contact Person ke-${index + 1}`;
                }
            });
        }

        // --------------------------------------
        // TAMBAH CONTACT PERSON
        // --------------------------------------

        function tambahContactPerson() {

            const fragment =
                contactTemplate.content.cloneNode(true);

            const item = fragment.querySelector(
                '.contact-person-item'
            );

            if (!item) return;

            const index = contactIndex++;

            item.querySelectorAll(
                '[data-field]'
            ).forEach(input => {

                const field = input.dataset.field;

                input.name =
                    `contact_persons[${index}][${field}]`;
            });

            // ----------------------------------
            // HAPUS CONTACT PERSON
            // ----------------------------------

            const btnHapus = item.querySelector(
                '.btn-hapus-contact'
            );

            if (btnHapus) {

                btnHapus.addEventListener(
                    'click',
                    async (event) => {

                        event.preventDefault();

                        const result = await Swal.fire({
                            title: 'Hapus Contact Person?',
                            text: 'Yakin ingin menghapus Contact Person ini dari formulir?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Ya, Hapus',
                            cancelButtonText: 'Batal',
                            confirmButtonColor: '#dc2626',
                            cancelButtonColor: '#64748b',
                            reverseButtons: true,
                            focusCancel: true
                        });

                        if (result.isConfirmed) {
                            item.remove();
                            perbaruiNomorContact();
                        }
                    }
                );
            }

            contactContainer.appendChild(item);

            perbaruiNomorContact();
        }

        btnTambahContact.addEventListener(
            'click',
            (event) => {
                event.preventDefault();
                tambahContactPerson();
            }
        );
    }

});
