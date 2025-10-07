class IssueStream extends HTMLElement {
  private source: EventSource | null = null;
  private targetEl: HTMLElement | null = null;

  connectedCallback() {
    const href = this.getAttribute('href');
    if (!href) {
      console.error('No href attribute found');
      return;
    }
    const target = this.getAttribute('target');
    if (!target) {
      console.error('No target attribute found');
      return;
    }
    const targetEl = document.querySelector(target);
    if (!targetEl || !(targetEl instanceof HTMLElement)) {
      console.error(`Could not find ${target} in the document`);
      return;
    }
    this.targetEl = targetEl;
    this.source = new EventSource(href, {
      withCredentials: true,
    });
    // this.source.onmessage = this.replaceTarget;
    this.source.addEventListener('update', this.replaceTarget);
  }

  replaceTarget = (event: MessageEvent<string>) => {
    if (!this.targetEl) {
      return;
    }
    // This is not safe at all, but we trust our server, YOLO!
    this.targetEl.innerHTML = event.data;
    console.log('updated contents');
  }

  disconnectedCallback() {
    if (this.source) {
      this.source.close();
      console.log('closing source');
    }
    this.source = null;
  }
}

customElements.define('issue-stream', IssueStream);

export default IssueStream;
