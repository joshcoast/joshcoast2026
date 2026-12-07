const assert = require("node:assert/strict");
const { readFileSync } = require("node:fs");
const path = require("node:path");
const { test } = require("node:test");
const vm = require("node:vm");

const source = readFileSync(path.join(__dirname, "../assets/js/client-teaser-image.js"), "utf8");

function createPanel(meta, image = null, postType = "client") {
	let render;
	let edits;
	const editor = {
		getCurrentPostType: () => postType,
		getEditedPostAttribute: () => meta,
	};
	const wp = {
		plugins: { registerPlugin: (name, settings) => { render = settings.render; } },
		editor: { PluginDocumentSettingPanel: "Panel" },
		element: { createElement: (type, props, ...children) => ({ type, props, children }) },
		components: { Button: "Button", Notice: "Notice", Spinner: "Spinner" },
		blockEditor: { MediaUpload: "MediaUpload", MediaUploadCheck: "MediaUploadCheck" },
		data: {
			useSelect: (callback) => callback(() => editor),
			useDispatch: () => ({
				editPost: (update) => { edits = update; meta = update.meta; },
			}),
		},
		coreData: { useEntityRecord: () => ({ record: image, hasResolved: true, isResolving: false }) },
		i18n: { __: (text) => text },
	};
	vm.runInNewContext(source, { window: { wp } });
	return { render: () => render(), edits: () => edits };
}

function find(node, type) {
	if (!node || typeof node !== "object") return undefined;
	if (node.type === type) return node;
	return node.children.map((child) => find(child, type)).find(Boolean);
}

test("selecting and removing a teaser preserves other metadata and the featured image", () => {
	const panel = createPanel({ unrelated: "keep me", _jc_client_teaser_image_id: 0 });
	const picker = find(panel.render(), "MediaUpload");
	assert.equal(picker.props.allowedTypes.join(","), "image");
	picker.props.onSelect({ id: 42 });
	assert.equal(panel.edits().meta._jc_client_teaser_image_id, 42);
	assert.equal(panel.edits().meta.unrelated, "keep me");
	assert.equal(Object.hasOwn(panel.edits(), "featured_media"), false);
	const selected = panel.render();
	assert.equal(find(selected, "MediaUpload").props.value, 42);
	find(selected, "Button").props.onClick();
	assert.equal(panel.edits().meta._jc_client_teaser_image_id, 0);
	assert.equal(panel.edits().meta.unrelated, "keep me");
	assert.equal(Object.hasOwn(panel.edits(), "featured_media"), false);
});

test("saved teaser selections show the attachment preview and allow replacement", () => {
	const panel = createPanel({ _jc_client_teaser_image_id: 42 }, {
		source_url: "/full.jpg",
		alt_text: "Project preview",
		media_details: { sizes: { medium: { source_url: "/medium.jpg" } } },
	});
	const tree = panel.render();
	assert.equal(find(tree, "img").props.src, "/medium.jpg");
	assert.equal(find(tree, "img").props.alt, "Project preview");
	find(tree, "MediaUpload").props.onSelect({ id: 43 });
	assert.equal(panel.edits().meta._jc_client_teaser_image_id, 43);
});

test("unavailable images are reported and the picker is limited to clients", () => {
	const panel = createPanel({ _jc_client_teaser_image_id: 42 });
	assert.equal(find(panel.render(), "Notice").props.status, "warning");
	assert.equal(find(createPanel({ _jc_client_teaser_image_id: 0 }).render(), "Notice"), undefined);
	assert.equal(createPanel({}, null, "post").render(), null);
});
