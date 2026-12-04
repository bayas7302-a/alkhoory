"""Tiny MCP client for the WordPress MCP adapter (same endpoint as the my-blog-elementor server)."""
import json, os, urllib.request
URL = os.environ.get("AA_WP_MCP_URL", "https://soharon.co.uk/alaseel/wp-json/mcp/mcp-adapter-default-server")
AUTH = os.environ["AA_WP_AUTH"]  # "Basic <base64 of user:application-password>"
_sid = None

def _post(body, sid=None):
    h = {"Authorization": AUTH, "Content-Type": "application/json", "Accept": "application/json, text/event-stream", "MCP-Protocol-Version": "2025-06-18"}
    if sid: h["Mcp-Session-Id"] = sid
    req = urllib.request.Request(URL, data=json.dumps(body).encode(), headers=h, method="POST")
    with urllib.request.urlopen(req, timeout=180) as r:
        return r.headers.get("Mcp-Session-Id"), r.read().decode()

def call(name, args):
    global _sid
    if not _sid:
        _sid, _ = _post({"jsonrpc": "2.0", "id": 1, "method": "initialize", "params": {"protocolVersion": "2025-06-18", "capabilities": {}, "clientInfo": {"name": "builder", "version": "1"}}})
        try:
            _post({"jsonrpc": "2.0", "method": "notifications/initialized"}, _sid)
        except Exception as e:
            print("note: initialized notification failed:", e)
    _, txt = _post({"jsonrpc": "2.0", "id": 2, "method": "tools/call", "params": {"name": name, "arguments": args}}, _sid)
    d = json.loads(txt)
    if "error" in d: raise RuntimeError(d["error"])
    t = d["result"]["content"][0]["text"]
    try: return json.loads(t)
    except Exception: return t

class Comp:
    """Collects xml + per-element config/style/classes/interactions."""
    def __init__(self): self.cfg, self.style, self.cls, self.inter, self.ed = {}, {}, {}, {}, {}; self.ids = set()
    def el(self, tag, cid, children="", config=None, style=None, classes=None, inter=None, decorative=False):
        assert cid not in self.ids, cid; self.ids.add(cid)
        if config: self.cfg[cid] = config
        if style: self.style[cid] = style
        if classes: self.cls[cid] = classes
        if inter: self.inter[cid] = inter
        if decorative: self.ed[cid] = {"decorative": True}
        return f'<{tag} configuration-id="{cid}">{children}</{tag}>'
    def build(self, post_id, xml, parent=None):
        args = {"post_id": post_id, "xml_structure": xml, "element_config": self.cfg, "style": self.style, "classes": self.cls, "interactions": self.inter, "editor_settings": self.ed}
        if parent: args["parent_id"] = parent
        return call("elementor-build-composition", args)

def anim(effect="slide", direction="bottom", dur=800, delay=0, trigger="scrollIn"):
    return [{"interaction_id": f"i{os.urandom(3).hex()}", "trigger": trigger, "animation": {"effect": effect, "type": "in", "direction": direction, "timing_config": {"duration": {"unit": "ms", "size": dur}, "delay": {"unit": "ms", "size": delay}}}}]

CHECK = {"value": "fa-solid fa-check", "library": "fa-solid"}
ICON_SVG = "width: 13px; height: 13px; display: flex; line-height: 0; color: var(--aa-white);"

def eyebrow(c, prefix, text):
    return c.el("e-flexbox", f"{prefix} eyebrow",
        c.el("e-div-block", f"{prefix} eyebrow bar", classes=["aa-eyebrow-bar"], decorative=True) +
        c.el("e-heading", f"{prefix} eyebrow text", config={"tag": "span", "title": text}, classes=["aa-eyebrow-text"]),
        classes=["aa-eyebrow"])
