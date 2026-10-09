<x-filament-panels::page>
    <div>
        <div class="ourteam-content-wrapper">
            <div class="ourteam-page-wrapper">
                <div class="ourteam-scrollytelling-text">
                    <div class="stuck-grid">
                        <div class="grid-item">Universitas Muhammadiyah Sukabumi</div>
                        <div class="grid-item">UMMI</div>
                        <div class="grid-item">Sukabumi</div>
                        <div class="grid-item">Jawa Barat</div>
                        <div class="grid-item">Indonesia</div>
                        <div class="grid-item">Pers Kampus</div>
                        <div class="grid-item">Pers UMMI</div>
                        <div class="grid-item">Wartawan</div>
                        <div class="grid-item">Media Pers</div>
                        <div class="grid-item">Team Pers</div>
                        <div class="grid-item special"><b>Unit Pers Mahasiswa (UPM) UMMI</b></div>
                        @foreach ($this->getMembersNames() as $item)
                            <div class="grid-item">{{ $item->name }}</div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="ourteam-main-container">
                @php
                    $groupedMembers = $this->getGroupedMembers();
                    $departments = $this->getDepartments();
                @endphp

                @if ($departments->isEmpty())
                    <div class="ourteam-empty-state ourteam-fade-up">
                        <div class="ourteam-empty-icon">👥</div>
                        <h3 class="ourteam-empty-title">No Team Members Yet</h3>
                        <p class="ourteam-empty-text">Team members will appear here once they are added.</p>
                    </div>
                @else
                    @foreach ($departments as $department)
                        @php
                            $departmentMembers = $groupedMembers->get($department->id, collect());
                        @endphp

                        @if ($departmentMembers->isNotEmpty())
                            <div class="ourteam-dept-section">
                                <div class="ourteam-dept-header ourteam-fade-up">
                                    <h2 class="ourteam-dept-title">
                                        <span class="ourteam-dept-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" style="width: 28px; height: 28px; color: white;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                        </span>
                                        <span>{{ $department->name }}</span>
                                        <span class="ourteam-members-counter">({{ $departmentMembers->count() }}
                                            {{ Str::plural('member', $departmentMembers->count()) }})</span>
                                    </h2>
                                </div>

                                <div class="scroll-stack-team-wrapper">

                                    @foreach ($departmentMembers as $member)
                                        @php
                                            $isBirthday = $member->isBirthdayToday();
                                            $memberAge = $member->getAge();
                                            $memberData = [
                                                'id' => $member->id,
                                                'name' => $member->name,
                                                'position' => ['name' => $member->position->name],
                                                'department' => ['name' => $member->department->name],
                                                'bio' =>
                                                    app()->getLocale() === 'en'
                                                        ? $member->bio_en ?? ($member->bio ?? '')
                                                        : $member->bio ?? '',
                                                'bio_en' => $member->bio_en ?? '',
                                                'email' => $member->email ?? '',
                                                'photo' => $member->photo ? \App\Support\MediaStorage::url($member->photo) : '',
                                                'social_instagram' => $member->social_instagram ?? '',
                                                'social_twitter' => $member->social_twitter ?? '',
                                                'social_linkedin' => $member->social_linkedin ?? '',
                                                'is_birthday' => $isBirthday,
                                                'age' => $memberAge,
                                            ];
                                        @endphp
                                        <div class="item-spacer-team {{ $isBirthday ? 'is-birthday' : '' }}">
                                            @if ($isBirthday)
                                                <div class="birthday-decoration"
                                                    onclick='event.stopPropagation(); openBirthdayModal(@json($memberData))'>
                                                    <div class="birthday-icon">🎂</div>
                                                    <div class="birthday-confetti">
                                                        <div class="confetti"></div>
                                                        <div class="confetti"></div>
                                                        <div class="confetti"></div>
                                                        <div class="confetti"></div>
                                                        <div class="confetti"></div>
                                                    </div>
                                                </div>
                                            @endif
                                            <figure class="item-image-team"
                                                onclick='openMemberModal(@json($memberData))'>
                                                <div class="ourteam-photo-wrapper">
                                                    @if ($member->photo)
                                                        <img src="{{ \App\Support\MediaStorage::url($member->photo) }}"
                                                            alt="{{ $member->name }}" class="ourteam-member-photo">
                                                    @else
                                                        <div class="ourteam-photo-placeholder">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor"
                                                                style="width: 80px; height: 80px;">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="1.5"
                                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                            </svg>
                                                        </div>
                                                    @endif
                                                    <div class="ourteam-level-badge">
                                                        {{ $member->position->name }}
                                                    </div>
                                                </div>

                                                <div class="ourteam-member-details">
                                                    <div
                                                        class="w-1/2 h-0.5 bg-white mx-auto -mt-10 absolute left-1/2 -translate-x-1/2 hidden md:block">
                                                    </div>

                                                    @if ($member->social_instagram || $member->social_twitter || $member->social_linkedin)
                                                        <div class="ourteam-social-container"
                                                            onclick="event.stopPropagation()">
                                                            @if ($member->social_instagram)
                                                                <a href="{{ $member->social_instagram }}"
                                                                    target="_blank"
                                                                    class="ourteam-social-btn ourteam-instagram"
                                                                    title="Instagram">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        width="20" height="20"
                                                                        viewBox="0 0 24 24" fill="currentColor">
                                                                        <path
                                                                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                                                    </svg>
                                                                </a>
                                                            @endif

                                                            @if ($member->social_twitter)
                                                                <a href="{{ $member->social_twitter }}" target="_blank"
                                                                    class="ourteam-social-btn ourteam-twitter"
                                                                    title="Twitter">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        width="20" height="20"
                                                                        viewBox="0 0 24 24" fill="currentColor">
                                                                        <path
                                                                            d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                                                    </svg>
                                                                </a>
                                                            @endif

                                                            @if ($member->social_linkedin)
                                                                <a href="{{ $member->social_linkedin }}"
                                                                    target="_blank"
                                                                    class="ourteam-social-btn ourteam-linkedin"
                                                                    title="LinkedIn">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        width="20" height="20"
                                                                        viewBox="0 0 24 24" fill="currentColor">
                                                                        <path
                                                                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                                                    </svg>
                                                                </a>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </figure>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

            <!-- Birthday Modal -->
            <div id="birthdayModal" class="birthday-modal">
                <div class="birthday-modal-overlay" onclick="closeBirthdayModal()"></div>
                <div class="birthday-modal-content">
                    <button class="birthday-modal-close" onclick="closeBirthdayModal()" aria-label="Close">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24"
                            height="24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>

                    <div class="birthday-modal-header">
                        <div class="birthday-modal-icon">🎉</div>
                        <div id="birthdayAvatar" class="birthday-modal-avatar-container"></div>
                        <h2 id="birthdayName" class="birthday-modal-name"></h2>
                        <div id="birthdayAge" class="birthday-modal-age"></div>
                    </div>

                    <div class="birthday-modal-body">
                        <div class="birthday-wishes">
                            <p id="birthdayMessage" class="birthday-message"></p>
                        </div>
                    </div>

                    <div class="birthday-balloons">
                        <div class="balloon"></div>
                        <div class="balloon"></div>
                        <div class="balloon"></div>
                    </div>
                </div>
            </div>

            <!-- Member Detail Modal -->
            <div id="memberModal" class="ourteam-modal-overlay">
                <div class="ourteam-modal-content">
                    <button class="ourteam-modal-close" onclick="closeMemberModal()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>

                    <div class="ourteam-modal-header">
                        <div id="modalAvatar"></div>
                        <h2 id="modalName" class="ourteam-modal-name"></h2>
                        <div id="modalPosition" class="ourteam-modal-position"></div>
                        <div id="modalDepartment" class="ourteam-modal-department"></div>
                    </div>

                    <div class="ourteam-modal-body">
                        <div id="modalBio" class="ourteam-modal-section" style="display: none;">
                            <h3 class="ourteam-modal-section-title">
                                <svg class="ourteam-modal-section-icon" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Biography
                            </h3>
                            <p id="modalBioText" class="ourteam-modal-bio"></p>
                        </div>

                        <div id="modalContact" class="ourteam-modal-section" style="display: none;">
                            <h3 class="ourteam-modal-section-title">
                                <svg class="ourteam-modal-section-icon" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                Contact Information
                            </h3>
                            <div id="modalContactGrid" class="ourteam-modal-contact-grid"></div>
                        </div>

                        <div id="modalSocial" class="ourteam-modal-section" style="display: none;">
                            <h3 class="ourteam-modal-section-title">
                                <svg class="ourteam-modal-section-icon" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Social Media
                            </h3>
                            <div id="modalSocialGrid" class="ourteam-modal-social-grid"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        @push('scripts')
            <script>
                // Birthday wishes generator
                function getBirthdayWish(name, age, locale = 'id') {
                    const wishes = {
                        id: [
                            `Selamat Ulang Tahun ke-${age}, ${name}! 🎉 Semoga tahun ini membawa lebih banyak kebahagiaan, kesuksesan, dan berkah dalam setiap langkahmu. Terus menginspirasi dan bersinar!`,
                            `Happy Birthday ${name}! 🎂 Di hari istimewamu yang ke-${age}, semoga semua impian dan harapanmu menjadi kenyataan. Tetap semangat dan terus berkarya!`,
                            `Selamat merayakan hari spesialmu, ${name}! 🎈 Usia ${age} tahun adalah momen indah untuk merayakan pencapaianmu. Semoga selalu diberkahi kesehatan dan kebahagiaan!`,
                            `Hore! Hari ini adalah hari istimewa ${name}! 🥳 Selamat ulang tahun yang ke-${age}! Terima kasih telah menjadi bagian penting dari keluarga besar UPM UMMI. Semoga sukses selalu!`,
                            `${name}, selamat ulang tahun! 🎊 Di usia ${age} tahun ini, semoga kamu terus berkembang dan meraih cita-citamu. Tetaplah menjadi pribadi yang luar biasa!`
                        ],
                        en: [
                            `Happy ${age}th Birthday, ${name}! 🎉 May this year bring you more happiness, success, and blessings in every step. Keep inspiring and shining!`,
                            `Happy Birthday ${name}! 🎂 On your special ${age}th day, may all your dreams and wishes come true. Stay enthusiastic and keep creating!`,
                            `Happy birthday, ${name}! 🎈 ${age} years old is a beautiful moment to celebrate your achievements. May you always be blessed with health and happiness!`,
                            `Hooray! Today is ${name}'s special day! 🥳 Happy ${age}th birthday! Thank you for being an important part of the UPM UMMI family. Wishing you continued success!`,
                            `${name}, happy birthday! 🎊 At ${age} years old, may you continue to grow and achieve your dreams. Keep being an amazing person!`
                        ]
                    };

                    const messages = wishes[locale] || wishes.id;
                    return messages[Math.floor(Math.random() * messages.length)];
                }

                function openBirthdayModal(member) {
                    if (!member || !member.is_birthday) return;

                    const modal = document.getElementById('birthdayModal');
                    const locale = '{{ app()->getLocale() }}';

                    // Set avatar
                    const avatarContainer = document.getElementById('birthdayAvatar');
                    avatarContainer.innerHTML = member.photo ?
                        `<img src="${member.photo}" class="birthday-avatar">` :
                        `<div class="birthday-avatar-placeholder">
                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>`;

                    // Set name and age
                    document.getElementById('birthdayName').textContent = member.name;
                    document.getElementById('birthdayAge').textContent = member.age ?
                        (locale === 'en' ? `Turning ${member.age} today!` : `Berusia ${member.age} tahun hari ini!`) :
                        (locale === 'en' ? 'Birthday Today!' : 'Ulang Tahun Hari Ini!');

                    // Generate and set birthday message
                    const message = getBirthdayWish(member.name, member.age || '🎂', locale);
                    document.getElementById('birthdayMessage').textContent = message;

                    // Show modal
                    modal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                }

                function closeBirthdayModal() {
                    const modal = document.getElementById('birthdayModal');
                    modal.classList.remove('active');
                    document.body.style.overflow = '';
                }

                function openMemberModal(member) {
                    if (!member) return;

                    const modal = document.getElementById('memberModal');

                    const avatarContainer = document.getElementById('modalAvatar');
                    avatarContainer.innerHTML = member.photo ?
                        `<img src="${member.photo}" class="ourteam-modal-avatar">` :
                        `<div class="ourteam-modal-avatar-placeholder">
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
               </div>`;

                    document.getElementById('modalName').textContent = member.name;
                    document.getElementById('modalPosition').textContent = member.position.name;
                    document.getElementById('modalDepartment').textContent = member.department.name + ' Department';

                    const bioSection = document.getElementById('modalBio');
                    if (member.bio) {
                        document.getElementById('modalBioText').textContent = '{{ app()->getLocale() }}' === 'en' ? (member
                            .bio_en || member.bio) : member.bio;
                        bioSection.style.display = 'block';
                    } else {
                        bioSection.style.display = 'none';
                    }

                    const contactSection = document.getElementById('modalContact');
                    const contactGrid = document.getElementById('modalContactGrid');
                    let contactHtml = '';

                    if (member.email) {
                        contactHtml += `
                <div class="ourteam-modal-contact-item">
                    <div class="ourteam-modal-contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="ourteam-modal-contact-info">
                        <div class="ourteam-modal-contact-label">Email</div>
                        <div class="ourteam-modal-contact-value">${member.email}</div>
                    </div>
                </div>`;
                    }

                    contactGrid.innerHTML = contactHtml;
                    contactSection.style.display = contactHtml ? 'block' : 'none';

                    const socialSection = document.getElementById('modalSocial');
                    const socialGrid = document.getElementById('modalSocialGrid');
                    let socialHtml = '';

                    if (member.social_instagram) {
                        socialHtml +=
                            `<a href="${member.social_instagram}" target="_blank"
                                                                class="ourteam-social-btn ourteam-instagram"
                                                                title="Instagram">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="20"
                                                                    height="20" viewBox="0 0 24 24"
                                                                    fill="currentColor">
                                                                    <path
                                                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                                                </svg></a>`;
                    }
                    if (member.social_twitter) {
                        socialHtml +=
                            `<a href="${member.social_twitter}" target="_blank"
                                                                class="ourteam-social-btn ourteam-twitter"
                                                                title="Twitter">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="20"
                                                                    height="20" viewBox="0 0 24 24"
                                                                    fill="currentColor">
                                                                    <path
                                                                        d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                                                </svg></a>`;
                    }
                    if (member.social_linkedin) {
                        socialHtml +=
                            `<a href="${member.social_linkedin}" target="_blank"
                                                                class="ourteam-social-btn ourteam-linkedin"
                                                                title="LinkedIn">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="20"
                                                                    height="20" viewBox="0 0 24 24"
                                                                    fill="currentColor">
                                                                    <path
                                                                        d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                                                </svg></a>`;
                    }

                    socialGrid.innerHTML = socialHtml;
                    socialSection.style.display = socialHtml ? 'block' : 'none';

                    modal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                }

                function closeMemberModal() {
                    const modal = document.getElementById('memberModal');
                    modal.classList.remove('active');
                    document.body.style.overflow = '';
                }

                document.getElementById('memberModal').addEventListener('click', (e) => {
                    if (e.target === e.currentTarget) closeMemberModal();
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') {
                        closeMemberModal();
                        closeBirthdayModal();
                    }
                });

                // Close birthday modal on overlay click
                document.getElementById('birthdayModal')?.addEventListener('click', (e) => {
                    if (e.target === e.currentTarget || e.target.classList.contains('birthday-modal-overlay')) {
                        closeBirthdayModal();
                    }
                });
            </script>
        @endpush

    </div>
</x-filament-panels::page>
