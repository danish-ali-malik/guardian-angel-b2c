import { InnerBlocks, useBlockProps, RichText } from "@wordpress/block-editor";

export default function Save(props) {
    const { attributes } = props;
    const { title, isOpen, defaultOpenOnFirstLoad, openIconUrl, closeIconUrl } = attributes;

    return (
        <div {...useBlockProps.save()}>
            <div
                className="accordion-item-header"
                data-open-icon-url={openIconUrl}
                data-close-icon-url={closeIconUrl}
            >
                <RichText.Content tagName="h5" value={title} />
                <span>
                    {isOpen ? (
                        openIconUrl ? (
                            <img src={openIconUrl} alt="Open Icon" width="24" height="24" />
                        ) : (
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                strokeWidth="2"
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                width="24"
                                height="24"
                                className="feather feather-chevron-up"
                            >
                                <polyline points="18 15 12 9 6 15"></polyline>
                            </svg>
                        )
                    ) : (
                        closeIconUrl ? (
                            <img src={closeIconUrl} alt="Close Icon" width="24" height="24" />
                        ) : (
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                strokeWidth="2"
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                width="24"
                                height="24"
                                className="feather feather-chevron-down"
                            >
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        )
                    )}
                </span>
            </div>

            <div
                className={`accordion-item-content ${
                    defaultOpenOnFirstLoad ? "is-default-open" : "is-closed"
                }`}
            >
                <InnerBlocks.Content />
            </div>
        </div>
    );
}
