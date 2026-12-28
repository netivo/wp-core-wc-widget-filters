class LinkFilter {
  constructor(selector) {
    this.selector = selector;
    this._checkboxEvent = this._checkboxEvent.bind(this);

    if (this.selector !== null) {
      this.selector.addEventListener('change', this._checkboxEvent);
      this.selector.addEventListener('click', this._checkboxEvent);
    }
  }

  _checkboxEvent(e) {
    if (!e.target || !e.target.matches('[data-element="checkbox"]')) {
      return;
    }
    e.preventDefault();
    window.location.href = e.target.getAttribute('data-link');
  }
}

export default LinkFilter;