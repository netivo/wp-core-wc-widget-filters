class HiddenFilters {
  constructor(selector) {
    this.selector = selector;

    this.button = this.selector.querySelector(
      '[data-element="hidden-options-button"]',
    );
    this.container = Array.from(
      this.selector.querySelectorAll(
        '[data-element="hidden-options-container"]',
      ),
    );
    this.dataEl = this.selector.querySelector(
      '[data-element="hidden-options-data"]',
    );

    this._onClickButton = this._onClickButton.bind(this);

    if (this.button !== null) {
      this.button.addEventListener("click", this._onClickButton);

      this.showMoreText = this.button.getAttribute("data-show-more-text");
      this.showLessText = this.button.getAttribute("data-show-less-text");
      this.showMoreAria = this.button.getAttribute("data-show-more-aria");
      this.showLessAria = this.button.getAttribute("data-show-less-aria");
    }
  }

  _hydrateHiddenOptions() {
    if (!this.dataEl) {
      return;
    }

    let items = [];
    try {
      items = JSON.parse(this.dataEl.textContent || "[]");
    } catch (err) {
      items = [];
    }

    const optionType = this.dataEl.getAttribute("data-option-type") || "attribute";
    const isBrand = optionType === "brand";
    const idPrefix = isBrand ? "tb-" : "t-";
    const labelPrefix = isBrand ? "tlb-" : "tl-";
    const fragment = document.createDocumentFragment();

    items.forEach((item) => {
      const wrapper = document.createElement("div");
      wrapper.className = "netivo-filters__term";
      wrapper.setAttribute("role", "none");
      wrapper.setAttribute("data-element", "hidden-options-container");
      wrapper.style.display = "none";

      const input = document.createElement("input");
      input.type = "checkbox";
      input.value = item.value;
      input.setAttribute("role", "menuitemcheckbox");
      input.setAttribute("aria-labelledby", `${labelPrefix}${item.id}`);
      input.setAttribute("data-link", item.link);
      input.id = `${idPrefix}${item.id}`;
      input.setAttribute("data-element", "checkbox");
      input.className = "form__checkbox";
      if (item.set) {
        input.checked = true;
      }

      const label = document.createElement("label");
      label.className = "netivo-filters__term-name";
      label.setAttribute("for", `${idPrefix}${item.id}`);
      label.id = `${labelPrefix}${item.id}`;
      if (isBrand) {
        label.appendChild(document.createTextNode(`${item.name} `));
        const countSpan = document.createElement("span");
        countSpan.className = "netivo-filters__term-count";
        countSpan.textContent = `(${item.count})`;
        label.appendChild(countSpan);
      } else {
        label.textContent = `${item.name} (${item.count})`;
      }

      wrapper.appendChild(input);
      wrapper.appendChild(label);
      fragment.appendChild(wrapper);
      this.container.push(wrapper);
    });

    this.button.parentNode.insertBefore(fragment, this.button);
    this.dataEl.remove();
    this.dataEl = null;
  }

  _onClickButton(e) {
    e.preventDefault();
    this._hydrateHiddenOptions();

    this.container.forEach((cont) => {
      if (!cont.classList.contains("active")) {
        cont.style.display = "flex";
        cont.classList.add("active");
      } else {
        cont.style.display = "none";
        cont.classList.remove("active");
      }
    });
    if (!this.button.classList.contains("active")) {
      this.button.classList.add("active");
      this.button.innerText = this.showLessText;
      this.button.setAttribute("aria-label", this.showLessAria);
      if (this.container.length > 0 && this.container[0].parentNode) {
        this.container[0].parentNode.focus();
      }
    } else {
      this.button.classList.remove("active");
      this.button.setAttribute("aria-label", this.showMoreAria);
      this.button.innerText = this.showMoreText;
    }
  }
}

export default HiddenFilters;
