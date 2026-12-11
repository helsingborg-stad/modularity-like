import StorageInterface from "../storage/storageInterface";
import LikeInstancesStorage from "../storage/likeInstancesStorage";

const tooltipAttribute: string = 'data-tooltip';
const pressedAttribute: string = 'aria-pressed';

export default class Like {
    private hasTooltip: boolean;
    private key: string;
    private pressable: Element;
    constructor(
        private likeStorage: StorageInterface,
        private likeInstancesStorage: LikeInstancesStorage,
        private button: Element,
        private wrapper: Element|null,
        private postId: string,
        private postType: string,
        private tooltipLike: string,
        private tooltipUnlike: string,
        private blogId: string
    ) {
        this.key = `${this.blogId}-${this.postId}`;
        this.pressable = this.wrapper ?? this.button;
        this.hasTooltip = Boolean(this.wrapper && (!!this.tooltipLike || !!this.tooltipUnlike));
        this.updateLikedStatus();
        this.setTooltip();
        this.setListener();
    }

    /**
     * Sets the click and keyboard listeners for the like button.
     */
    private setListener() {
        this.pressable.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.like();
        });

        this.pressable.addEventListener('keydown', (e) => {
            const key = (e as KeyboardEvent).key;
            if (key !== 'Enter' && key !== ' ') {
                return;
            }

            e.preventDefault();
            e.stopPropagation();
            this.like();
        });
    }

    /**
     * Stores the like and updates every like button for the post.
     */
    private like() {
        this.likeStorage.set(this.postId, this.postType, this.blogId);
        this.toggleLiked();
        window.dispatchEvent(this.likedPostsUpdatedEvent());
    }

    /**
     * Sets the tooltip for the like button.
     */
    private setTooltip() {
        if (!this.hasTooltip) {
            return;
        }

        const isLiked = this.likeStorage.get()[this.key];

        if (isLiked) {
            if (this.tooltipUnlike) {
                this.wrapper!.setAttribute(tooltipAttribute, this.tooltipUnlike);
            } else {
                this.wrapper!.removeAttribute(tooltipAttribute);
            }
        } else {
            if (this.tooltipLike) {
                this.wrapper!.setAttribute(tooltipAttribute, this.tooltipLike);
            } else {
                this.wrapper!.removeAttribute(tooltipAttribute);
            }
        }
    }

    /**
     * Toggles the like button (liked/not liked) and updates all like buttons with the same postId.
     */
    private toggleLiked() {
        this.likeInstancesStorage.getInstances(this.key).forEach((instance) => {
            instance.updateLikedStatus();
            instance.setTooltip();
        });
	}

    /**
     * Updates the state of the like button (liked/not liked) through aria-pressed,
     * which the toggleAriaPressed icons use to show its filled state.
     * The styleguide's AriaPressedToggler also flips aria-pressed on click,
     * so the value is set again after all click listeners have run.
     */
    public updateLikedStatus() {
        const isLiked = String(Boolean(this.likeStorage.get()[this.key]));
        this.pressable.setAttribute(pressedAttribute, isLiked);
        window.setTimeout(() => this.pressable.setAttribute(pressedAttribute, isLiked), 0);
    }

    /**
     * Custom event to update liked posts length.
     * @returns {CustomEvent}
     */
    public likedPostsUpdatedEvent() { 
		return new CustomEvent('likedPostsLengthUpdated', {});
    }
}