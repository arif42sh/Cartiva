<!-- Alpine Live Countdown Helper Component -->
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('hotDealsSlider', () => ({
            autoPlay: true,
            interval: null,
            isHovered: false,

            init() {
                this.startAutoScroll();
            },

            startAutoScroll() {
                this.stopAutoScroll();
                this.interval = setInterval(() => {
                    if (!this.isHovered && this.autoPlay) {
                        this.scrollNext();
                    }
                }, 3500);
            },

            stopAutoScroll() {
                if (this.interval) {
                    clearInterval(this.interval);
                    this.interval = null;
                }
            },

            scrollNext() {
                const slider = this.$refs.hotSlider;
                if (!slider) return;
                const card = slider.querySelector('.hot-deal-card');
                const step = card ? (card.offsetWidth + 16) : 320;
                const maxScroll = slider.scrollWidth - slider.clientWidth;

                if (slider.scrollLeft >= maxScroll - 15) {
                    slider.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    slider.scrollBy({ left: step, behavior: 'smooth' });
                }
            },

            scrollPrev() {
                const slider = this.$refs.hotSlider;
                if (!slider) return;
                const card = slider.querySelector('.hot-deal-card');
                const step = card ? (card.offsetWidth + 16) : 320;

                if (slider.scrollLeft <= 15) {
                    slider.scrollTo({ left: slider.scrollWidth, behavior: 'smooth' });
                } else {
                    slider.scrollBy({ left: -step, behavior: 'smooth' });
                }
            },

            toggleAutoPlay() {
                this.autoPlay = !this.autoPlay;
                if (this.autoPlay) {
                    this.startAutoScroll();
                } else {
                    this.stopAutoScroll();
                }
            }
        }));

        Alpine.data('categoriesSlider', () => ({
            autoPlay: true,
            interval: null,
            isHovered: false,

            init() {
                this.startAutoScroll();
            },

            startAutoScroll() {
                this.stopAutoScroll();
                this.interval = setInterval(() => {
                    if (!this.isHovered && this.autoPlay) {
                        this.scrollNext();
                    }
                }, 3000);
            },

            stopAutoScroll() {
                if (this.interval) {
                    clearInterval(this.interval);
                    this.interval = null;
                }
            },

            scrollNext() {
                const slider = this.$refs.catSlider;
                if (!slider) return;
                const card = slider.querySelector('.category-slider-card');
                const step = card ? (card.offsetWidth + 12) : 152;
                const maxScroll = slider.scrollWidth - slider.clientWidth;
                if (maxScroll <= 10) return;

                if (slider.scrollLeft >= maxScroll - 15) {
                    slider.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    slider.scrollBy({ left: step, behavior: 'smooth' });
                }
            },

            scrollPrev() {
                const slider = this.$refs.catSlider;
                if (!slider) return;
                const card = slider.querySelector('.category-slider-card');
                const step = card ? (card.offsetWidth + 12) : 152;
                const maxScroll = slider.scrollWidth - slider.clientWidth;
                if (maxScroll <= 10) return;

                if (slider.scrollLeft <= 15) {
                    slider.scrollTo({ left: maxScroll, behavior: 'smooth' });
                } else {
                    slider.scrollBy({ left: -step, behavior: 'smooth' });
                }
            }
        }));

        Alpine.data('flashSalesSlider', () => ({
            autoPlay: true,
            interval: null,
            isHovered: false,

            init() {
                this.startAutoScroll();
            },

            startAutoScroll() {
                this.stopAutoScroll();
                this.interval = setInterval(() => {
                    if (!this.isHovered && this.autoPlay) {
                        this.scrollNext();
                    }
                }, 3500);
            },

            stopAutoScroll() {
                if (this.interval) {
                    clearInterval(this.interval);
                    this.interval = null;
                }
            },

            scrollNext() {
                const slider = this.$refs.flashSlider;
                if (!slider) return;
                const card = slider.querySelector('.flash-deal-card');
                const step = card ? (card.offsetWidth + 16) : 281;
                const maxScroll = slider.scrollWidth - slider.clientWidth;
                if (maxScroll <= 10) return;

                if (slider.scrollLeft >= maxScroll - 15) {
                    slider.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    slider.scrollBy({ left: step, behavior: 'smooth' });
                }
            },

            scrollPrev() {
                const slider = this.$refs.flashSlider;
                if (!slider) return;
                const card = slider.querySelector('.flash-deal-card');
                const step = card ? (card.offsetWidth + 16) : 281;
                const maxScroll = slider.scrollWidth - slider.clientWidth;
                if (maxScroll <= 10) return;

                if (slider.scrollLeft <= 15) {
                    slider.scrollTo({ left: maxScroll, behavior: 'smooth' });
                } else {
                    slider.scrollBy({ left: -step, behavior: 'smooth' });
                }
            }
        }));

        Alpine.data('groupCountdown', (initialSeconds) => ({
            secondsLeft: initialSeconds,
            timeString: '00:00:00',
            timer: null,

            start() {
                this.updateString();
                this.timer = setInterval(() => {
                    if (this.secondsLeft > 0) {
                        this.secondsLeft--;
                        this.updateString();
                    } else {
                        this.timeString = '00:00:00 (Ending)';
                        clearInterval(this.timer);
                    }
                }, 1000);
            },

            updateString() {
                if (this.secondsLeft <= 0) {
                    this.timeString = '00:00:00';
                    return;
                }
                const h = Math.floor(this.secondsLeft / 3600);
                const m = Math.floor((this.secondsLeft % 3600) / 60);
                const s = this.secondsLeft % 60;
                this.timeString = `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
            }
        }));
    });
</script>

@endsection
