(function (plugins, editor, element, components, blockEditor, data, coreData, i18n) {
	"use strict";

	var el = element.createElement;
	var __ = i18n.__;

	function ClientTeaserImagePanel() {
		var post = data.useSelect(function (select) {
			return {
				type: select("core/editor").getCurrentPostType(),
				meta: select("core/editor").getEditedPostAttribute("meta") || {},
			};
		}, []);
		var editPost = data.useDispatch("core/editor").editPost;
		var imageId = post.meta._jc_client_teaser_image_id || 0;
		var imageState = coreData.useEntityRecord("postType", "attachment", imageId, {
			enabled: !!imageId,
		});
		var image = imageState.record;

		if (post.type !== "client") {
			return null;
		}

		function setImage(imageId) {
			editPost({
				meta: Object.assign({}, post.meta, { _jc_client_teaser_image_id: imageId }),
			});
		}

		return el(
			editor.PluginDocumentSettingPanel,
			{ name: "jc-client-teaser-image", title: __("Teaser image", "jc-16bit-arcade") },
			el(
				"p",
				null,
				__("Used on the homepage client card. Leave empty to use the featured image. The case-study image is unchanged.", "jc-16bit-arcade")
			),
			imageState.isResolving && el(components.Spinner),
			image && el("img", {
				src: image.media_details?.sizes?.medium?.source_url || image.source_url,
				alt: image.alt_text || "",
				style: { display: "block", maxWidth: "100%", height: "auto", marginBottom: "12px" },
			}),
			!!imageId && imageState.hasResolved && !image && el(
				components.Notice,
				{ status: "warning", isDismissible: false },
				__("This image is unavailable. Select another image or remove it to use the featured image.", "jc-16bit-arcade")
			),
			el(
				blockEditor.MediaUploadCheck,
				null,
				el(blockEditor.MediaUpload, {
					title: __("Select teaser image", "jc-16bit-arcade"),
					allowedTypes: ["image"],
					value: imageId,
					onSelect: function (media) {
						setImage(media.id);
					},
					render: function (controls) {
						return el(
							components.Button,
							{ variant: "secondary", onClick: controls.open },
							imageId ? __("Replace teaser image", "jc-16bit-arcade") : __("Set teaser image", "jc-16bit-arcade")
						);
					},
				}),
				!!imageId && el(
					components.Button,
					{ variant: "tertiary", isDestructive: true, onClick: function () { setImage(0); } },
					__("Remove teaser image", "jc-16bit-arcade")
				)
			)
		);
	}

	plugins.registerPlugin("jc-client-teaser-image", { render: ClientTeaserImagePanel });
})(window.wp.plugins, window.wp.editor, window.wp.element, window.wp.components, window.wp.blockEditor, window.wp.data, window.wp.coreData, window.wp.i18n);
