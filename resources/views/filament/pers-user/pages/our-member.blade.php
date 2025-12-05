<x-filament-panels::page>
    <div>
        @push('styles')
            <style>
                /* Root wrapper to fix Livewire multiple root elements error */
                .ourteam-content-wrapper {
                    position: relative;
                    width: 100%;
                    height: 100%;
                }

                /* Page Container */
                .ourteam-main-container {
                    padding: 2rem 0;
                    min-height: 100vh;
                    position: relative;
                    z-index: 10;
                }

                /* Department Section */
                .ourteam-dept-section {
                    margin-bottom: 4rem;
                    overflow: hidden;
                }

                .ourteam-dept-header {
                    position: relative;
                    background: linear-gradient(135deg, #2f4d65 0%, #1a2f3d 50%, #2f4d65 100%);
                    padding: 2rem 2.5rem;
                    border-radius: 24px;
                    margin-bottom: 1rem;
                    transform: translateY(0);
                    transition: all 0.5s cubic-bezier(0.23, 1, 0.320, 1);
                    overflow: hidden;
                }

                .ourteam-dept-header::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    pointer-events: none;
                }

                .ourteam-dept-header::after {
                    content: '';
                    position: absolute;
                    top: -50%;
                    left: -50%;
                    width: 200%;
                    height: 200%;
                    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
                    opacity: 0;
                    transition: opacity 0.5s ease;
                    pointer-events: none;
                }

                .ourteam-dept-header:hover {
                    transform: translateY(-4px) scale(1.01);
                }

                .ourteam-dept-header:hover::after {
                    opacity: 1;
                }

                .ourteam-dept-title {
                    color: #ffffff;
                    font-family: "Playfair", serif;
                    font-size: 2.5rem;
                    font-weight: 800;
                    margin: 0;
                    display: flex;
                    align-items: center;
                    gap: 1rem;
                    position: relative;
                    z-index: 2;
                    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                }

                .ourteam-dept-icon {
                    width: 48px;
                    height: 48px;
                    background: rgba(255, 255, 255, 0.2);
                    border-radius: 16px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: all 0.3s ease;
                    backdrop-filter: blur(10px);
                }

                .ourteam-dept-header:hover .ourteam-dept-icon {
                    transform: rotate(360deg) scale(1.1);
                    background: rgba(255, 255, 255, 0.3);
                }

                .ourteam-members-counter {
                    font-size: 1.125rem;
                    font-weight: 500;
                    opacity: 0.95;
                    background: rgba(255, 255, 255, 0.15);
                    padding: 0.5rem 1rem;
                    border-radius: 12px;
                    backdrop-filter: blur(5px);
                }

                /* Members Grid */
                .ourteam-members-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
                    gap: 2.5rem;
                    margin-bottom: 4rem;
                }

                .ourteam-member-card {
                    background: #ffffff;
                    border-radius: 24px;
                    overflow: hidden;
                    box-shadow:
                        0 8px 32px rgba(0, 0, 0, 0.06),
                        0 4px 16px rgba(0, 0, 0, 0.04);
                    transition: all 0.6s cubic-bezier(0.23, 1, 0.320, 1);
                    position: relative;
                    cursor: pointer;
                    border: 1px solid rgba(47, 77, 101, 0.05);
                }

                .ourteam-member-card::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: linear-gradient(135deg, rgba(47, 77, 101, 0.02) 0%, transparent 50%);
                    opacity: 0;
                    transition: opacity 0.4s ease;
                    pointer-events: none;
                    z-index: 1;
                }

                .ourteam-member-card:hover {
                    transform: translateY(-12px) scale(1.03);
                    box-shadow:
                        0 24px 48px rgba(47, 77, 101, 0.12),
                        0 8px 32px rgba(47, 77, 101, 0.08);
                    border-color: rgba(47, 77, 101, 0.15);
                }

                .ourteam-member-card:hover::before {
                    opacity: 1;
                }

                /* Photo Container */
                .ourteam-photo-wrapper {
                    position: relative;
                    width: 100%;
                    padding-top: 75%;
                    overflow: hidden;
                    background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
                }

                .ourteam-member-photo {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    transition: all 0.6s cubic-bezier(0.23, 1, 0.320, 1);
                }

                .ourteam-member-card:hover .ourteam-member-photo,
                .item-image-team:hover .ourteam-member-photo {
                    transform: scale(1.15);
                    filter: brightness(1.05);
                }

                .ourteam-level-badge {
                    position: absolute;
                    top: 1rem;
                    right: 1rem;
                    background: rgba(255, 255, 255, 0.95);
                    color: #2f4d65;
                    padding: 0.625rem 1.25rem;
                    border-radius: 24px;
                    font-size: 0.75rem;
                    font-weight: 700;
                    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
                    z-index: 10;
                    backdrop-filter: blur(10px);
                    border: 1px solid rgba(47, 77, 101, 0.1);
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                    transition: all 0.3s ease;
                }

                .ourteam-member-card:hover .ourteam-level-badge,
                .item-image-team:hover .ourteam-level-badge {
                    background: #2f4d65;
                    color: #ffffff;
                    transform: scale(1.05);
                }

                .ourteam-photo-placeholder {
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    color: #cbd5e0;
                    transition: all 0.3s ease;
                }

                .ourteam-member-card:hover .ourteam-photo-placeholder {
                    transform: translate(-50%, -50%) scale(1.1);
                    color: #a0aec0;
                }

                /* Member Info */
                .ourteam-member-details {
                    padding: 1rem;
                    position: absolute;
                    bottom: 0;
                    left: 50%;
                    background-color: #f7fafc;
                    width: 100%;
                    transform: translateX(-50%);
                    z-index: 2;
                }

                .ourteam-member-name {
                    font-family: "Playfair", serif;
                    font-size: 1.375rem;
                    font-weight: 700;
                    color: #1a202c;
                    margin-bottom: 0.5rem;
                    line-height: 1.3;
                    transition: color 0.3s ease;
                }

                .ourteam-member-card:hover .ourteam-member-name {
                    color: #2f4d65;
                }

                .ourteam-member-role {
                    color: #2f4d65;
                    font-weight: 600;
                    font-size: 1rem;
                    margin-bottom: 0.375rem;
                    text-transform: capitalize;
                }

                .ourteam-member-dept {
                    color: #718096;
                    font-size: 0.875rem;
                    margin-bottom: 1.25rem;
                    font-style: italic;
                }

                .ourteam-member-bio {
                    color: #4a5568;
                    font-size: 0.875rem;
                    line-height: 1.7;
                    margin-bottom: 1.5rem;
                    display: -webkit-box;
                    -webkit-line-clamp: 3;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                }

                /* Contact Information */
                .ourteam-contact-info {
                    display: flex;
                    gap: 0.75rem;
                    margin-bottom: 1.5rem;
                    flex-wrap: wrap;
                }

                .ourteam-contact-chip {
                    display: flex;
                    align-items: center;
                    gap: 0.375rem;
                    color: #4a5568;
                    font-size: 0.75rem;
                    background: #f7fafc;
                    padding: 0.5rem 1rem;
                    border-radius: 12px;
                    border: 1px solid #e2e8f0;
                    transition: all 0.3s ease;
                }

                .ourteam-contact-chip:hover {
                    background: #edf2f7;
                    border-color: #cbd5e0;
                    transform: translateY(-1px);
                }

                /* Social Media Links */
                .ourteam-social-container {
                    display: flex;
                    gap: 1rem;
                    justify-content: center;
                }

                .ourteam-social-btn {
                    width: 44px;
                    height: 44px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #f7fafc;
                    color: #718096;
                    transition: all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
                    text-decoration: none;
                    border: 2px solid transparent;
                    position: relative;
                    overflow: hidden;
                }

                .ourteam-social-btn::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    transform: scale(0);
                    transition: transform 0.4s ease;
                    border-radius: 50%;
                    z-index: -1;
                }

                .ourteam-social-btn:hover {
                    transform: translateY(-3px) scale(1.1);
                    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
                    border-color: rgba(255, 255, 255, 0.3);
                }

                .ourteam-social-btn:hover::before {
                    transform: scale(1);
                }

                .ourteam-social-btn.ourteam-instagram:hover::before {
                    background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
                }

                .ourteam-social-btn.ourteam-twitter:hover::before {
                    background: #1DA1F2;
                }

                .ourteam-social-btn.ourteam-linkedin:hover::before {
                    background: #0077b5;
                }

                .ourteam-social-btn.ourteam-instagram:hover,
                .ourteam-social-btn.ourteam-twitter:hover,
                .ourteam-social-btn.ourteam-linkedin:hover {
                    color: white;
                }

                /* Empty State */
                .ourteam-empty-state {
                    text-align: center;
                    padding: 5rem 2rem;
                    color: #718096;
                    background: #ffffff;
                    border-radius: 24px;
                    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.06);
                    margin: 2rem 0;
                }

                .ourteam-empty-icon {
                    font-size: 5rem;
                    margin-bottom: 1.5rem;
                    opacity: 0.4;
                }

                .ourteam-empty-title {
                    font-family: "Playfair", serif;
                    font-size: 1.875rem;
                    font-weight: 700;
                    margin-bottom: 0.75rem;
                    color: #2d3748;
                }

                .ourteam-empty-text {
                    font-size: 1rem;
                    line-height: 1.6;
                }

                /* Responsive Design */
                @media (max-width: 768px) {
                    .ourteam-members-grid {
                        grid-template-columns: 1fr;
                        gap: 2rem;
                    }

                    .ourteam-dept-title {
                        font-size: 2rem;
                        flex-direction: column;
                        text-align: center;
                        gap: 1rem;
                    }

                    .ourteam-dept-header {
                        padding: 1.5rem 1rem;
                    }

                    .ourteam-member-details {
                        width: 70%;
                        background-color: unset;
                        padding: 1.5rem;
                    }

                    .ourteam-photo-wrapper {
                        padding-top: 80%;
                    }
                }

                @media (max-width: 480px) {
                    .ourteam-members-grid {
                        gap: 1.5rem;
                    }

                    .ourteam-dept-title {
                        font-size: 1.75rem;
                    }

                    .ourteam-member-name {
                        font-size: 1.25rem;
                    }

                    .ourteam-contact-info {
                        gap: 0.5rem;
                    }

                    .ourteam-contact-chip {
                        font-size: 0.6875rem;
                        padding: 0.375rem 0.75rem;
                    }
                }

                /* Animation Classes */
                .ourteam-fade-up {
                    animation: ourteamFadeUp 0.8s cubic-bezier(0.23, 1, 0.320, 1) forwards;
                    opacity: 0;
                }

                @keyframes ourteamFadeUp {
                    from {
                        opacity: 0;
                        transform: translateY(40px);
                    }

                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }

                /* Staggered animation delays */
                .ourteam-member-card:nth-child(1) {
                    animation-delay: 0.1s;
                }

                .ourteam-member-card:nth-child(2) {
                    animation-delay: 0.2s;
                }

                .ourteam-member-card:nth-child(3) {
                    animation-delay: 0.3s;
                }

                .ourteam-member-card:nth-child(4) {
                    animation-delay: 0.4s;
                }

                .ourteam-member-card:nth-child(5) {
                    animation-delay: 0.5s;
                }

                .ourteam-member-card:nth-child(6) {
                    animation-delay: 0.6s;
                }

                .ourteam-member-card:nth-child(7) {
                    animation-delay: 0.7s;
                }

                .ourteam-member-card:nth-child(8) {
                    animation-delay: 0.8s;
                }

                /* scrollytelling text */
                @-webkit-keyframes zoom-in {
                    0% {
                        transform: translateZ(-800px);
                        opacity: 0;
                        -webkit-filter: blur(2px);
                        filter: blur(2px);
                    }

                    50% {
                        transform: translateZ(0px);
                        opacity: 1;
                        -webkit-filter: blur(0px);
                        filter: blur(0px);
                    }

                    100% {
                        transform: translateZ(800px);
                        opacity: 0;
                        -webkit-filter: blur(2px);
                        filter: blur(2px);
                    }
                }

                @keyframes zoom-in {
                    0% {
                        transform: translateZ(-800px);
                        opacity: 0;
                        -webkit-filter: blur(2px);
                        filter: blur(2px);
                    }

                    50% {
                        transform: translateZ(0px);
                        opacity: 1;
                        -webkit-filter: blur(0px);
                        filter: blur(0px);
                    }

                    100% {
                        transform: translateZ(800px);
                        opacity: 0;
                        -webkit-filter: blur(2px);
                        filter: blur(2px);
                    }
                }

                .stuck-grid {
                    block-size: 100svh;
                    perspective: 1000px;
                    transform-style: preserve-3d;

                    display: grid;
                    grid: repeat(4, 25dvh) / repeat(4, 25dvw);
                    place-items: center;

                    position: -webkit-sticky;

                    position: sticky;
                    top: 0;
                    left: 0;

                    overflow: clip;

                    >.grid-item {
                        transform-style: preserve-3d;

                        font-size: 5vmin;
                        font-weight: lighter;

                        text-wrap: nowrap;

                        @supports (animation-timeline: scroll()) {
                            @media (prefers-reduced-motion: no-preference) {
                                -webkit-animation: zoom-in linear both;
                                animation: zoom-in linear both;
                                animation-timeline: scroll(root block);
                                will-change: transform, opacity, filter;
                            }
                        }

                        &.special.special {
                            grid-row: 2 / span 2;
                            grid-column: 2 / span 2;
                        }

                        >b {
                            font-size: 15vmin;
                        }

                        &:nth-of-type(1) {
                            animation-range: 40% 50%;
                        }

                        &:nth-of-type(2) {
                            animation-range: 20% 30%;
                        }

                        &:nth-of-type(3) {
                            animation-range: 52% 62%;
                        }

                        &:nth-of-type(4) {
                            animation-range: 50% 60%;
                        }

                        &:nth-of-type(5) {
                            animation-range: 45% 55%;
                        }

                        &:nth-of-type(6) {
                            animation-range: 10% 20%;
                        }

                        &:nth-of-type(7) {
                            animation-range: 90% 100%;
                        }

                        &:nth-of-type(8) {
                            animation-range: 30% 40%;
                        }

                        &:nth-of-type(9) {
                            animation-range: 80% 90%;
                        }

                        &:nth-of-type(10) {
                            animation-range: 70% 80%;
                        }

                        &:nth-of-type(11) {
                            animation-range: -10% 50%;
                        }

                        &:nth-of-type(12) {
                            animation-range: 52% 62%;
                        }

                        &:nth-of-type(13) {
                            animation-range: 15% 25%;
                        }

                        &:nth-of-type(14) {
                            animation-range: 7% 17%;
                        }

                        &:nth-of-type(15) {
                            animation-range: 75% 85%;
                        }

                        &:nth-of-type(16) {
                            animation-range: 3% 13%;
                        }

                        &:nth-of-type(17) {
                            animation-range: 87% 97%;
                        }

                        &:nth-of-type(18) {
                            animation-range: 42% 52%;
                        }

                        &:nth-of-type(19) {
                            animation-range: 57% 67%;
                        }

                        &:nth-of-type(20) {
                            animation-range: 37% 47%;
                        }

                        &:nth-of-type(21) {
                            animation-range: 12% 22%;
                        }

                        &:nth-of-type(22) {
                            animation-range: 8% 18%;
                        }

                        &:nth-of-type(23) {
                            animation-range: 84% 94%;
                        }

                        &:nth-of-type(24) {
                            animation-range: 33% 43%;
                        }

                        &:nth-of-type(25) {
                            animation-range: 48% 58%;
                        }

                        &:nth-of-type(26) {
                            animation-range: 13% 23%;
                        }

                        &:nth-of-type(27) {
                            animation-range: 78% 88%;
                        }

                        &:nth-of-type(28) {
                            animation-range: 62% 72%;
                        }

                        &:nth-of-type(29) {
                            animation-range: 31% 41%;
                        }

                        &:nth-of-type(30) {
                            animation-range: 8% 18%;
                        }

                        &:nth-of-type(31) {
                            animation-range: 4% 14%;
                        }

                        &:nth-of-type(32) {
                            animation-range: 74% 84%;
                        }

                        &:nth-of-type(33) {
                            animation-range: 61% 71%;
                        }

                        &:nth-of-type(34) {
                            animation-range: 26% 36%;
                        }

                        &:nth-of-type(35) {
                            animation-range: 63% 73%;
                        }

                        &:nth-of-type(36) {
                            animation-range: 11% 21%;
                        }

                        &:nth-of-type(37) {
                            animation-range: 89% 99%;
                        }

                        &:nth-of-type(38) {
                            animation-range: 33% 43%;
                        }

                        &:nth-of-type(39) {
                            animation-range: 88% 98%;
                        }

                        &:nth-of-type(40) {
                            animation-range: 22% 32%;
                        }

                        &:nth-of-type(41) {
                            animation-range: 16% 26%;
                        }

                        &:nth-of-type(42) {
                            animation-range: 26% 36%;
                        }

                        &:nth-of-type(43) {
                            animation-range: 66% 76%;
                        }

                        &:nth-of-type(44) {
                            animation-range: 3% 13%;
                        }

                        &:nth-of-type(45) {
                            animation-range: 44% 54%;
                        }

                        &:nth-of-type(46) {
                            animation-range: 11% 21%;
                        }

                        &:nth-of-type(47) {
                            animation-range: 23% 33%;
                        }

                        &:nth-of-type(48) {
                            animation-range: 39% 49%;
                        }

                        &:nth-of-type(49) {
                            animation-range: 59% 69%;
                        }

                        &:nth-of-type(50) {
                            animation-range: 6% 16%;
                        }

                        &:nth-of-type(51) {
                            animation-range: 14% 24%;
                        }

                        &:nth-of-type(52) {
                            animation-range: 68% 78%;
                        }

                        &:nth-of-type(53) {
                            animation-range: 35% 45%;
                        }

                        &:nth-of-type(54) {
                            animation-range: 72% 82%;
                        }

                        &:nth-of-type(55) {
                            animation-range: 18% 28%;
                        }

                        &:nth-of-type(56) {
                            animation-range: 55% 65%;
                        }

                        &:nth-of-type(57) {
                            animation-range: 9% 19%;
                        }

                        &:nth-of-type(58) {
                            animation-range: 81% 91%;
                        }

                        &:nth-of-type(59) {
                            animation-range: 28% 38%;
                        }

                        &:nth-of-type(60) {
                            animation-range: 64% 74%;
                        }

                        &:nth-of-type(61) {
                            animation-range: 17% 27%;
                        }

                        &:nth-of-type(62) {
                            animation-range: 76% 86%;
                        }

                        &:nth-of-type(63) {
                            animation-range: 41% 51%;
                        }

                        &:nth-of-type(64) {
                            animation-range: 5% 15%;
                        }

                        &:nth-of-type(65) {
                            animation-range: 54% 64%;
                        }

                        &:nth-of-type(66) {
                            animation-range: 24% 34%;
                        }

                        &:nth-of-type(67) {
                            animation-range: 69% 79%;
                        }

                        &:nth-of-type(68) {
                            animation-range: 36% 46%;
                        }

                        &:nth-of-type(69) {
                            animation-range: 82% 92%;
                        }

                        &:nth-of-type(70) {
                            animation-range: 19% 29%;
                        }

                        &:nth-of-type(71) {
                            animation-range: 58% 68%;
                        }

                        &:nth-of-type(72) {
                            animation-range: 27% 37%;
                        }

                        &:nth-of-type(73) {
                            animation-range: 73% 83%;
                        }

                        &:nth-of-type(74) {
                            animation-range: 43% 53%;
                        }

                        &:nth-of-type(75) {
                            animation-range: 2% 12%;
                        }

                        &:nth-of-type(76) {
                            animation-range: 65% 75%;
                        }

                        &:nth-of-type(77) {
                            animation-range: 32% 42%;
                        }

                        &:nth-of-type(78) {
                            animation-range: 85% 95%;
                        }

                        &:nth-of-type(79) {
                            animation-range: 21% 31%;
                        }

                        &:nth-of-type(80) {
                            animation-range: 60% 70%;
                        }

                        &:nth-of-type(81) {
                            animation-range: 29% 39%;
                        }

                        &:nth-of-type(82) {
                            animation-range: 71% 81%;
                        }

                        &:nth-of-type(83) {
                            animation-range: 46% 56%;
                        }

                        &:nth-of-type(84) {
                            animation-range: 1% 11%;
                        }

                        &:nth-of-type(85) {
                            animation-range: 67% 77%;
                        }

                        &:nth-of-type(86) {
                            animation-range: 34% 44%;
                        }

                        &:nth-of-type(87) {
                            animation-range: 86% 96%;
                        }

                        &:nth-of-type(88) {
                            animation-range: 25% 35%;
                        }

                        &:nth-of-type(89) {
                            animation-range: 56% 66%;
                        }

                        &:nth-of-type(90) {
                            animation-range: 38% 48%;
                        }

                        &:nth-of-type(91) {
                            animation-range: 79% 89%;
                        }

                        &:nth-of-type(92) {
                            animation-range: 47% 57%;
                        }

                        &:nth-of-type(93) {
                            animation-range: 15% 25%;
                        }

                        &:nth-of-type(94) {
                            animation-range: 70% 80%;
                        }

                        &:nth-of-type(95) {
                            animation-range: 40% 50%;
                        }

                        &:nth-of-type(96) {
                            animation-range: 83% 93%;
                        }

                        &:nth-of-type(97) {
                            animation-range: 30% 40%;
                        }

                        &:nth-of-type(98) {
                            animation-range: 53% 63%;
                        }

                        &:nth-of-type(99) {
                            animation-range: 20% 30%;
                        }

                        &:nth-of-type(100) {
                            animation-range: 77% 87%;
                        }

                        @supports (animation-timeline: scroll()) {
                            &:nth-of-type(1) {
                                grid-area: 1/1;
                            }

                            &:nth-of-type(2) {
                                grid-area: 1/2;
                            }

                            &:nth-of-type(3) {
                                grid-area: 1/3;
                            }

                            &:nth-of-type(4) {
                                grid-area: 1/4;
                            }

                            &:nth-of-type(5) {
                                grid-area: 2/1;
                            }

                            &:nth-of-type(6) {
                                grid-area: 2/2;
                            }

                            &:nth-of-type(7) {
                                grid-area: 2/3;
                            }

                            &:nth-of-type(8) {
                                grid-area: 2/4;
                            }

                            &:nth-of-type(9) {
                                grid-area: 3/1;
                            }

                            &:nth-of-type(10) {
                                grid-area: 3/2;
                            }

                            &:nth-of-type(11) {
                                grid-area: 3/3;
                            }

                            &:nth-of-type(12) {
                                grid-area: 3/4;
                            }

                            &:nth-of-type(13) {
                                grid-area: 4/1;
                            }

                            &:nth-of-type(14) {
                                grid-area: 4/2;
                            }

                            &:nth-of-type(15) {
                                grid-area: 4/3;
                            }

                            &:nth-of-type(16) {
                                grid-area: 4/4;
                            }

                            &:nth-of-type(17) {
                                grid-area: 2/1;
                            }

                            &:nth-of-type(18) {
                                grid-area: 2/2;
                            }

                            &:nth-of-type(19) {
                                grid-area: 2/3;
                            }

                            &:nth-of-type(20) {
                                grid-area: 2/4;
                            }

                            &:nth-of-type(21) {
                                grid-area: 3/1;
                            }

                            &:nth-of-type(22) {
                                grid-area: 3/2;
                            }

                            &:nth-of-type(23) {
                                grid-area: 3/3;
                            }

                            &:nth-of-type(24) {
                                grid-area: 3/4;
                            }

                            &:nth-of-type(25) {
                                grid-area: 1/1;
                            }

                            &:nth-of-type(26) {
                                grid-area: 1/2;
                            }

                            &:nth-of-type(27) {
                                grid-area: 1/3;
                            }

                            &:nth-of-type(28) {
                                grid-area: 1/4;
                            }

                            &:nth-of-type(29) {
                                grid-area: 4/1;
                            }

                            &:nth-of-type(30) {
                                grid-area: 4/2;
                            }

                            &:nth-of-type(31) {
                                grid-area: 4/3;
                            }

                            &:nth-of-type(32) {
                                grid-area: 4/4;
                            }

                            &:nth-of-type(33) {
                                grid-area: 2/1;
                            }

                            &:nth-of-type(34) {
                                grid-area: 2/2;
                            }

                            &:nth-of-type(35) {
                                grid-area: 2/3;
                            }

                            &:nth-of-type(36) {
                                grid-area: 2/4;
                            }

                            &:nth-of-type(37) {
                                grid-area: 3/1;
                            }

                            &:nth-of-type(38) {
                                grid-area: 3/2;
                            }

                            &:nth-of-type(39) {
                                grid-area: 3/3;
                            }

                            &:nth-of-type(40) {
                                grid-area: 3/4;
                            }

                            &:nth-of-type(41) {
                                grid-area: 1/1;
                            }

                            &:nth-of-type(42) {
                                grid-area: 1/2;
                            }

                            &:nth-of-type(43) {
                                grid-area: 1/3;
                            }

                            &:nth-of-type(44) {
                                grid-area: 1/4;
                            }

                            &:nth-of-type(45) {
                                grid-area: 4/1;
                            }

                            &:nth-of-type(46) {
                                grid-area: 4/2;
                            }

                            &:nth-of-type(47) {
                                grid-area: 4/3;
                            }

                            &:nth-of-type(48) {
                                grid-area: 4/4;
                            }

                            &:nth-of-type(49) {
                                grid-area: 3/1;
                            }

                            &:nth-of-type(50) {
                                grid-area: 3/2;
                            }

                            &:nth-of-type(51) {
                                grid-area: 3/3;
                            }

                            &:nth-of-type(52) {
                                grid-area: 3/4;
                            }

                            &:nth-of-type(53) {
                                grid-area: 1/1;
                            }

                            &:nth-of-type(54) {
                                grid-area: 1/2;
                            }

                            &:nth-of-type(55) {
                                grid-area: 1/3;
                            }

                            &:nth-of-type(56) {
                                grid-area: 1/4;
                            }

                            &:nth-of-type(57) {
                                grid-area: 2/1;
                            }

                            &:nth-of-type(58) {
                                grid-area: 2/2;
                            }

                            &:nth-of-type(59) {
                                grid-area: 2/3;
                            }

                            &:nth-of-type(60) {
                                grid-area: 2/4;
                            }

                            &:nth-of-type(61) {
                                grid-area: 3/1;
                            }

                            &:nth-of-type(62) {
                                grid-area: 3/2;
                            }

                            &:nth-of-type(63) {
                                grid-area: 3/3;
                            }

                            &:nth-of-type(64) {
                                grid-area: 3/4;
                            }

                            &:nth-of-type(65) {
                                grid-area: 4/1;
                            }

                            &:nth-of-type(66) {
                                grid-area: 4/2;
                            }

                            &:nth-of-type(67) {
                                grid-area: 4/3;
                            }

                            &:nth-of-type(68) {
                                grid-area: 4/4;
                            }

                            &:nth-of-type(69) {
                                grid-area: 1/1;
                            }

                            &:nth-of-type(70) {
                                grid-area: 1/2;
                            }

                            &:nth-of-type(71) {
                                grid-area: 1/3;
                            }

                            &:nth-of-type(72) {
                                grid-area: 1/4;
                            }

                            &:nth-of-type(73) {
                                grid-area: 2/1;
                            }

                            &:nth-of-type(74) {
                                grid-area: 2/2;
                            }

                            &:nth-of-type(75) {
                                grid-area: 2/3;
                            }

                            &:nth-of-type(76) {
                                grid-area: 2/4;
                            }

                            &:nth-of-type(77) {
                                grid-area: 3/1;
                            }

                            &:nth-of-type(78) {
                                grid-area: 3/2;
                            }

                            &:nth-of-type(79) {
                                grid-area: 3/3;
                            }

                            &:nth-of-type(80) {
                                grid-area: 3/4;
                            }

                            &:nth-of-type(81) {
                                grid-area: 4/1;
                            }

                            &:nth-of-type(82) {
                                grid-area: 4/2;
                            }

                            &:nth-of-type(83) {
                                grid-area: 4/3;
                            }

                            &:nth-of-type(84) {
                                grid-area: 4/4;
                            }

                            &:nth-of-type(85) {
                                grid-area: 1/1;
                            }

                            &:nth-of-type(86) {
                                grid-area: 1/2;
                            }

                            &:nth-of-type(87) {
                                grid-area: 1/3;
                            }

                            &:nth-of-type(88) {
                                grid-area: 1/4;
                            }

                            &:nth-of-type(89) {
                                grid-area: 2/1;
                            }

                            &:nth-of-type(90) {
                                grid-area: 2/2;
                            }

                            &:nth-of-type(91) {
                                grid-area: 2/3;
                            }

                            &:nth-of-type(92) {
                                grid-area: 2/4;
                            }

                            &:nth-of-type(93) {
                                grid-area: 3/1;
                            }

                            &:nth-of-type(94) {
                                grid-area: 3/2;
                            }

                            &:nth-of-type(95) {
                                grid-area: 3/3;
                            }

                            &:nth-of-type(96) {
                                grid-area: 3/4;
                            }

                            &:nth-of-type(97) {
                                grid-area: 4/1;
                            }

                            &:nth-of-type(98) {
                                grid-area: 4/2;
                            }

                            &:nth-of-type(99) {
                                grid-area: 4/3;
                            }

                            &:nth-of-type(100) {
                                grid-area: 4/4;
                            }
                        }
                    }
                }

                @layer support {
                    .ourteam-scrollytelling-text {
                        box-sizing: border-box;
                        margin: 0;
                    }

                    .ourteam-scrollytelling-text {
                        block-size: 100%;
                        color-scheme: dark light;
                    }

                    .ourteam-scrollytelling-text {
                        min-block-size: 400vh;
                        font-family: system-ui, sans-serif;
                    }
                }

                /* Wrapper adjustments for full width */
                .ourteam-page-wrapper {
                    margin-left: calc(-50vw + 50%);
                    margin-right: calc(-50vw + 50%);
                    margin-top: calc(-50vw + 50%);
                    width: 100vw;
                    position: relative;
                }

                .ourteam-scrollytelling-text {
                    width: 100vw;
                    margin: 0;
                    padding: 0;
                }

                .stuck-grid {
                    margin: 0 !important;
                    width: 100vw !important;
                    max-width: 100vw !important;
                    left: 0 !important;
                    right: 0 !important;
                }

                /* Override Filament padding */
                .fi-page-content-ctn {
                    padding: 0 !important;
                    margin: 0 !important;
                }

                /* Modal Styles */
                .ourteam-modal-overlay {
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(0, 0, 0, 0.6);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    z-index: 9999;
                    backdrop-filter: blur(8px);
                    opacity: 0;
                    visibility: hidden;
                    transition: all 0.3s cubic-bezier(0.23, 1, 0.320, 1);
                }

                .ourteam-modal-overlay.active {
                    opacity: 1;
                    visibility: visible;
                }

                .ourteam-modal-content {
                    background: white;
                    border-radius: 24px;
                    min-width: 50vw;
                    max-width: 80vw;
                    max-height: 90vh;
                    overflow-y: auto;
                    position: relative;
                    box-shadow:
                        0 25px 50px -12px rgba(0, 0, 0, 0.25),
                        0 0 0 1px rgba(255, 255, 255, 0.1);
                    transform: scale(0.8) translateY(40px);
                    transition: all 0.3s cubic-bezier(0.23, 1, 0.320, 1);
                }

                .ourteam-modal-overlay.active .ourteam-modal-content {
                    transform: scale(1) translateY(0);
                }

                .ourteam-modal-close {
                    position: absolute;
                    top: 1.5rem;
                    right: 1.5rem;
                    width: 40px;
                    height: 40px;
                    background: rgba(255, 255, 255, 0.9);
                    border: none;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    z-index: 10;
                    transition: all 0.3s ease;
                    backdrop-filter: blur(10px);
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                }

                .ourteam-modal-close:hover {
                    background: rgba(255, 255, 255, 1);
                    transform: scale(1.1);
                }

                .ourteam-modal-header {
                    position: relative;
                    background: linear-gradient(135deg, #2f4d65 0%, #1a2f3d 100%);
                    padding: 2rem;
                    border-radius: 24px 24px 0 0;
                    overflow: hidden;
                }

                .ourteam-modal-header::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, transparent 50%, rgba(255, 255, 255, 0.05) 100%);
                    pointer-events: none;
                }

                .ourteam-modal-avatar {
                    width: 120px;
                    height: 120px;
                    border-radius: 50%;
                    object-fit: cover;
                    border: 4px solid rgba(255, 255, 255, 0.3);
                    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
                    margin: 0 auto 1.5rem;
                    display: block;
                }

                .ourteam-modal-avatar-placeholder {
                    width: 120px;
                    height: 120px;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.2);
                    border: 4px solid rgba(255, 255, 255, 0.3);
                    margin: 0 auto 1.5rem;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: rgba(255, 255, 255, 0.8);
                }

                .ourteam-modal-name {
                    color: white;
                    font-family: "Playfair", serif;
                    font-size: 2rem;
                    font-weight: 700;
                    margin-bottom: 0.5rem;
                    text-align: center;
                    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
                }

                .ourteam-modal-position {
                    color: rgba(255, 255, 255, 0.9);
                    font-size: 1.25rem;
                    font-weight: 600;
                    text-align: center;
                    margin-bottom: 0.5rem;
                }

                .ourteam-modal-department {
                    color: rgba(255, 255, 255, 0.8);
                    font-size: 1rem;
                    text-align: center;
                    font-style: italic;
                }

                .ourteam-modal-body {
                    padding: 2rem;
                }

                .ourteam-modal-section {
                    margin-bottom: 2rem;
                }

                .ourteam-modal-section:last-child {
                    margin-bottom: 0;
                }

                .ourteam-modal-section-title {
                    font-size: 1.25rem;
                    font-weight: 700;
                    color: #2f4d65;
                    margin-bottom: 1rem;
                    display: flex;
                    align-items: center;
                    gap: 0.75rem;
                }

                .ourteam-modal-section-icon {
                    width: 24px;
                    height: 24px;
                    color: #2f4d65;
                }

                .ourteam-modal-bio {
                    color: #4a5568;
                    line-height: 1.7;
                    font-size: 1rem;
                }

                .ourteam-modal-contact-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                    gap: 1rem;
                }

                .ourteam-modal-contact-item {
                    background: #f8fafc;
                    padding: 1.25rem;
                    border-radius: 16px;
                    border: 1px solid #e2e8f0;
                    transition: all 0.3s ease;
                    display: flex;
                    align-items: center;
                    gap: 1rem;
                }

                .ourteam-modal-contact-item:hover {
                    background: #edf2f7;
                    border-color: #cbd5e0;
                    transform: translateY(-2px);
                    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
                }

                .ourteam-modal-contact-icon {
                    width: 40px;
                    height: 40px;
                    background: #2f4d65;
                    color: white;
                    border-radius: 12px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    flex-shrink: 0;
                }

                .ourteam-modal-contact-info {
                    flex: 1;
                }

                .ourteam-modal-contact-label {
                    font-size: 0.875rem;
                    font-weight: 600;
                    color: #718096;
                    margin-bottom: 0.25rem;
                }

                .ourteam-modal-contact-value {
                    font-size: 1rem;
                    font-weight: 600;
                    color: #2d3748;
                }

                .ourteam-modal-social-grid {
                    display: flex;
                    justify-content: center;
                    gap: 1.5rem;
                    flex-wrap: wrap;
                }

                .ourteam-modal-social-btn {
                    width: 60px;
                    height: 60px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    text-decoration: none;
                    transition: all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
                    position: relative;
                    overflow: hidden;
                    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
                }

                .ourteam-modal-social-btn:hover {
                    transform: translateY(-4px) scale(1.1);
                    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.3);
                }

                .ourteam-modal-social-btn.instagram {
                    background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
                }

                .ourteam-modal-social-btn.twitter {
                    background: #1DA1F2;
                }

                .ourteam-modal-social-btn.linkedin {
                    background: #0077b5;
                }

                @media (max-width: 768px) {
                    .ourteam-modal-content {
                        max-width: 85vw;
                        max-height: 85vh;
                    }

                    .ourteam-modal-header {
                        padding: 1.5rem;
                    }

                    .ourteam-modal-body {
                        padding: 1.5rem;
                    }

                    .ourteam-modal-name {
                        font-size: 1.75rem;
                    }

                    .ourteam-modal-position {
                        font-size: 1.125rem;
                    }

                    .ourteam-modal-contact-grid {
                        grid-template-columns: 1fr;
                    }

                    .ourteam-modal-social-grid {
                        gap: 1rem;
                    }

                    .ourteam-modal-social-btn {
                        width: 50px;
                        height: 50px;
                    }
                }

                /* Responsive fixes for social media on mobile */
                @media (max-width: 480px) {
                    .ourteam-social-container {
                        margin: 0 -1rem;
                        padding-left: 1rem;
                        padding-right: 1rem;
                        gap: 0.75rem;
                        border-left: none;
                        border-right: none;
                        border-radius: 0;
                        background: #f8fafc;
                        border-radius: 4rem;
                        margin-top: 1rem;
                        padding-top: 0.5rem;
                        padding-bottom: 0.5rem;
                    }

                    .ourteam-social-btn {
                        width: 38px;
                        height: 38px;
                        flex-shrink: 0;
                    }

                    .ourteam-member-details {
                        padding-bottom: 1rem;
                    }
                }

                /* demo slider image */
                @-webkit-keyframes slide-in-images-team {
                    from {
                        transform: translateX(-100cqi) scale(0.75);
                    }
                }

                @keyframes slide-in-images-team {
                    from {
                        transform: translateX(-100cqi) scale(0.75);
                    }
                }

                .scroll-stack-team-wrapper {
                    container-type: inline-size;
                    inline-size: 100cqi;

                    display: grid;
                    grid-auto-flow: column;

                    overflow-x: auto;
                    -ms-scroll-snap-type: x mandatory;
                    scroll-snap-type: x mandatory;
                    -ms-scroll-chaining: none;
                    overscroll-behavior: contain;
                    scrollbar-color: #2f4d65 transparent;

                    gap: 1rem;
                    padding-inline: 5rem;
                    scroll-padding-inline: 5rem;
                    padding-block: 0px 20px;

                    &::before,
                    &::after {
                        content: '';
                        display: block;
                    }

                    &::before {
                        order: 0;
                        inline-size: 10cqi;
                    }

                    &::after {
                        order: 9999;
                        inline-size: 20cqi;
                    }

                    .item-spacer-team {
                        scroll-snap-align: start;

                        /* Set order from first to last (correct order) */
                        &:nth-child(1) {
                            order: 1;
                            z-index: 10;
                        }

                        &:nth-child(2) {
                            order: 2;
                            z-index: 9;
                        }

                        &:nth-child(3) {
                            order: 3;
                            z-index: 8;
                        }

                        &:nth-child(4) {
                            order: 4;
                            z-index: 7;
                        }

                        &:nth-child(5) {
                            order: 5;
                            z-index: 6;
                        }

                        &:nth-child(6) {
                            order: 6;
                            z-index: 5;
                        }

                        &:nth-child(7) {
                            order: 7;
                            z-index: 4;
                        }

                        &:nth-child(8) {
                            order: 8;
                            z-index: 3;
                        }

                        &:nth-child(9) {
                            order: 9;
                            z-index: 2;
                        }

                        &:nth-child(10) {
                            order: 10;
                            z-index: 1;
                        }

                        /* For departments with more than 10 members */
                        &:nth-child(n+11) {
                            order: 999;
                            z-index: 1;
                        }
                    }

                    .item-image-team {
                        @supports (animation-timeline: view()) {
                            @media (prefers-reduced-motion: no-preference) {
                                -webkit-animation: slide-in-images-team linear both;
                                animation: slide-in-images-team linear both;
                                animation-timeline: view(x);
                                animation-range: cover -75cqi contain 20cqi;
                            }
                        }

                        flex-shrink: 0;
                        block-size: 60cqb;
                        aspect-ratio: 9/16;
                        background: light-dark(#ccc, #444);
                        box-shadow: var(--shadow-5);
                        border-radius: 20px;
                        overflow: hidden;

                        display: flex;

                        @container (width < 480px)

                            {
                            block-size: 50cqb;
                        }

                        >img {
                            inline-size: 100%;
                            block-size: 100%;
                            -o-object-fit: cover;
                            object-fit: cover;
                            transition: transform 0.6s cubic-bezier(0.23, 1, 0.320, 1);
                        }

                        &:hover>img {
                            transform: scale(1.15);
                        }
                    }
                }

                @layer support {
                    .scroll-stack-team-wrapper {
                        scrollbar-width: thin;
                        scrollbar-color: #2f4d65 transparent;
                        margin-left: -10px;
                    }

                    .scroll-stack-team-wrapper::-webkit-scrollbar {
                        height: 8px;
                    }

                    .scroll-stack-team-wrapper::-webkit-scrollbar-track {
                        background: transparent;

                    }

                    .scroll-stack-team-wrapper::-webkit-scrollbar-thumb {
                        background-color: #2f4d65;
                        border-radius: 4px;
                    }
                }
            </style>
        @endpush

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
                                                'photo' => $member->photo ? Storage::url($member->photo) : '',
                                                'social_instagram' => $member->social_instagram ?? '',
                                                'social_twitter' => $member->social_twitter ?? '',
                                                'social_linkedin' => $member->social_linkedin ?? '',
                                            ];
                                        @endphp
                                        <div class="item-spacer-team">
                                            <figure class="item-image-team"
                                                onclick='openMemberModal(@json($memberData))'>
                                                <div class="ourteam-photo-wrapper">
                                                    @if ($member->photo)
                                                        <img src="{{ Storage::url($member->photo) }}"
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
                                                                <a href="{{ $member->social_linkedin }}" target="_blank"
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

        </div> <!-- Close ourteam-content-wrapper -->

        @push('scripts')
            <script>
                // Open modal
                function openMemberModal(member) {
                    if (!member) return;

                    const modal = document.getElementById('memberModal');

                    // Avatar
                    const avatarContainer = document.getElementById('modalAvatar');
                    avatarContainer.innerHTML = member.photo ?
                        `<img src="${member.photo}" class="ourteam-modal-avatar">` :
                        `<div class="ourteam-modal-avatar-placeholder">
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
               </div>`;

                    // Basic info
                    document.getElementById('modalName').textContent = member.name;
                    document.getElementById('modalPosition').textContent = member.position.name;
                    document.getElementById('modalDepartment').textContent = member.department.name + ' Department';

                    // BIO
                    const bioSection = document.getElementById('modalBio');
                    if (member.bio) {
                        document.getElementById('modalBioText').textContent = '{{ app()->getLocale() }}' === 'en' ? (member
                            .bio_en || member.bio) : member.bio;
                        bioSection.style.display = 'block';
                    } else {
                        bioSection.style.display = 'none';
                    }

                    // Contact info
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

                    // Social media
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

                    // Show modal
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
                    if (e.key === 'Escape') closeMemberModal();
                });
            </script>
        @endpush

    </div>
</x-filament-panels::page>
