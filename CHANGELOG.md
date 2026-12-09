# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.1] - 2026-12-09

### Added
- Composer suggests `hryvinskyi/magento2-gdpr`.

## [1.0.0] - 2026-11-30

### Added
- Request types, statuses, origins, subject kinds and erasure methods, with the rules of which types are destructive,
  which statuses are open or final, and who may cancel a request in which status: the subject while it waits for
  confirmation or for its run, and a store operator also once it failed.
- The subject value, its factory and its resolver, and the subject reference and guest claim input shapes.
- The read-only request, its search results, planned steps, export archive files and privacy action log entries.
- Services for customer, guest and admin requests, the per-type admin API facades, cancel and retry for the admin
  API, request plans, the request runner, archive access, the privacy action log and its entry factory.
- Extension points: entity providers and their pool, field anonymisers and anonymisation seeds, export renderers and
  their pool, guest ownership verifiers, inactive subject sources, subject activity and storefront links.
- Refusals for an open request of the same kind, too many attempts and an invalid request.
- The admin request search takes its criteria as `searchCriteria`, the name Magento's REST clients send them under
  (`searchCriteria[filter_groups][…]`).
- The anonymisation instruction replaces a value held inside a field, such as one key of a payment's gateway details,
  with the strategy of a field type the caller names and the seed of that field and of the key the caller gives.
- The journal actions are published as one enum whose values are the codes stored in the privacy action log.
- A guest's request can be read with the token of its e-mailed link, under the checks of the confirm and cancel links
  and with their one refusal, so a page can name the request before the guest acts on it.
- The operators' subject reference may name the kind of subject meant: "guest" keeps an e-mail address with its
  website the guest's even when an account holds the same address there, and "customer" asks for an account.
- A request status says whether the subject may still confirm it: only while it waits for its e-mail confirmation.
- A locked customer account is refused with a refusal of its own, apart from a wrong password.
- One answer to whether a signed-in customer is offered the privacy features, by the store the account belongs to.
- The delay before a subject's destructive request is published as requests are scheduled with it.
- A signed-in customer opens the archive of their own export without a token.
- The actor types of the privacy action log are published as one closed enum whose values are the stored codes, and
  the entry factory takes one of them. A request origin names the actor that makes a request of it: cron for the
  store's own clean-up.
- The customer account's place in a run is published: every other entity sorts below it.
- One rule for an anonymised e-mail address, an address in the reserved `.invalid` top-level domain, with its SQL
  pattern.
- One reader of typed values from a fetched database row, refusing a missing column or a value of another type.
- An inactivity source returns a page of its candidates from an offset.
