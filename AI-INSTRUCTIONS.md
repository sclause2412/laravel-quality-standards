# Project Specification and AI Instructions

## Specification Status

**Not specified.** This file is a placeholder, not an approved application specification.

The technical baseline and documentation templates do not define the application's purpose, business rules, or intended behavior. Do not infer these requirements from example code, installed packages, or framework defaults.

## Before Implementing Application Features

If this project uses AI-assisted development, create a detailed specification in this file with the user before implementing application features.

While the status is **Not specified**:

1. Tell the user that the project does not yet have an approved application specification.
2. Ask whether they want to provide an existing specification or need guidance through the specification process.
3. If guidance is needed, follow the process below. Do not invent answers or silently choose business behavior.
4. Do not implement application features until the user has reviewed and explicitly approved the specification.

Explicitly requested work on documentation, the specification itself, or the technical baseline may proceed without an application specification, provided it does not introduce or assume application-specific behavior.

## Specification Process

Work in small, focused rounds of questions. Start with the project's purpose and scope, then ask follow-up questions based on the user's answers. Explain relevant options and trade-offs when the user needs help deciding.

Capture the following in this file, in enough detail to guide implementation:

- **Purpose and users:** the problem being solved, intended users, and desired outcomes.
- **Scope:** required features, priorities, and explicit exclusions.
- **Workflows and interface:** main user journeys, screens or endpoints, inputs, outputs, validation, and error states.
- **Roles and permissions:** who may view or change which data and perform which actions.
- **Data and business rules:** entities, relationships, invariants, lifecycle, retention, and deletion behavior.
- **Integrations:** external services, exchanged data, authentication, and failure handling.
- **Non-functional requirements:** security, privacy, accessibility, localization, and measurable performance or reliability needs.
- **Technical constraints:** required stack, environment, compatibility, and relevant baseline conventions.
- **Acceptance criteria:** observable examples and testable outcomes for each required feature.

Mark unresolved questions explicitly. Distinguish user-confirmed decisions from proposals awaiting approval. If a topic does not apply, confirm that with the user rather than inventing a requirement.

Present the completed draft for review. Resolve questions that affect the agreed scope before requesting approval. Only after explicit user approval, replace the placeholder status with **Approved** and retain the agreed specification and ongoing rules below. Do not mark the specification approved on your own.

## Ongoing Rules

- Read this file before working on a project task.
- Follow the approved specification. If it is incomplete for the requested change, clarify the missing requirements with the user before implementing them.
- If a request conflicts with this file, stop before making the conflicting change. Explain the conflict and ask whether the user wants a one-time exception, a corrected request, or a specification update. Apply an exception or specification change only with explicit approval.
- Keep this file consistent with approved decisions. Do not treat existing code or an implementation choice as permission to change specified behavior.
- Keep credentials, secrets, and personal data out of this file; use non-sensitive examples.
