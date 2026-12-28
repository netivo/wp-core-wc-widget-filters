class AttributeFilter {
    constructor(selector) {
        this.selector = selector;
        this.filter = this.selector.querySelector('[data-element="filter"]');

        this._changeFilter = this._changeFilter.bind(this);

        if (this.filter !== null) {
            this.selector.addEventListener('change', this._changeFilter);
        }
    }

    _changeFilter(e) {
        if (!e.target || !e.target.matches('[data-element="checkbox"]')) {
            return;
        }
        let checkedInp = this.selector.querySelectorAll('[data-element="checkbox"]:checked');
        let checked = [];
        checkedInp.forEach(chk => {
            checked.push(chk.value);
        })
        console.log(checked);
        this.filter.value = checked.join(',');
    }
}

export default AttributeFilter;