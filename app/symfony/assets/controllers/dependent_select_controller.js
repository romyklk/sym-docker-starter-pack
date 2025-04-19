import { Controller } from '@hotwired/stimulus'

export default class extends Controller {
	static targets = ['memberSelect']
	
	connect() {
		this.entiteSelect = this.element.querySelector('select')
		this.entiteSelect.addEventListener('change', this.onEntiteChange.bind(this))
	}
	
	async onEntiteChange(event) {
		const entiteId = event.target.value
		
		if (!entiteId) return
		
		const url = `/api/members-by-entite/${entiteId}`
		
		try {
			const response = await fetch(url, {
				headers: {
					'Accept': 'application/json'
				}
			})
			
			if (!response.ok) {
				throw new Error('Erreur lors du chargement des membres')
			}
			
			const members = await response.json()
			this.updateMemberOptions(members)
		} catch (error) {
			console.error(error)
		}
	}
	
	updateMemberOptions(members) {
		const select = this.memberSelectTarget
		select.innerHTML = ''
		
		members.forEach(member => {
			const option = document.createElement('option')
			option.value = member.id
			option.textContent = member.name
			select.appendChild(option)
		})
	}
}
